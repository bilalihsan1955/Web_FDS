<?php

namespace App\Chatbot;

use App\Support\ClientIp;

/**
 * Kuota pertanyaan per pengunjung (per IP, IPv6 per /64) dan penghitung lonjakan seluruh situs.
 *
 * Penghitung disimpan di transient dan dinaikkan di bawah kunci MySQL singkat, sehingga
 * permintaan serentak tidak saling menimpa hitungan.
 */
class RateLimiter
{
    public const PER_MINUTE = 10;
    public const PER_DAY    = 120;

    /** Total permintaan chat seluruh pengunjung per menit; di atas angka ini verifikasi manusia diwajibkan. */
    public const SURGE_PER_MINUTE = 60;

    public function __construct(private string $ip) {}

    /** Masih ada kuota untuk IP ini? (tidak menambah hitungan) */
    public function allowed(): bool
    {
        foreach ($this->buckets() as [$key, $limit]) {
            if ((int) get_transient($key) >= $limit) {
                return false;
            }
        }

        return true;
    }

    /** Catat satu pertanyaan yang dijawab untuk IP ini. */
    public function hit(): void
    {
        foreach ($this->buckets() as [$key, , $ttl]) {
            self::increment($key, $ttl);
        }
    }

    /** Catat satu permintaan ke total situs menit ini, lalu kembalikan totalnya. */
    public static function globalHit(): int
    {
        return self::increment('fds_chat_rl_all_' . gmdate('YmdHi'), 2 * MINUTE_IN_SECONDS);
    }

    public static function surging(int $requestsThisMinute): bool
    {
        return $requestsThisMinute > (int) apply_filters('fds_chatbot_surge_per_minute', self::SURGE_PER_MINUTE);
    }

    /**
     * @return array<int, array{0: string, 1: int, 2: int}> [kunci transient, batas, umur detik]
     */
    private function buckets(): array
    {
        $id = md5(ClientIp::bucket($this->ip));

        return [
            ['fds_chat_rl_m_' . md5($id . gmdate('YmdHi')), self::PER_MINUTE, MINUTE_IN_SECONDS],
            ['fds_chat_rl_d_' . md5($id . gmdate('Ymd')), self::PER_DAY, DAY_IN_SECONDS],
        ];
    }

    private static function increment(string $key, int $ttl): int
    {
        global $wpdb;
        $lock   = Slots::lockName('counter');
        $locked = (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 1)', $lock)) === '1';
        $count  = (int) get_transient($key) + 1;
        set_transient($key, $count, $ttl);
        if ($locked) {
            $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
        }

        return $count;
    }
}
