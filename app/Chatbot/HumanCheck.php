<?php

namespace App\Chatbot;

use App\Support\ClientIp;

/**
 * Verifikasi manusia (Cloudflare Turnstile) yang hanya diminta saat lalu lintas chat melonjak.
 *
 * Memakai kunci Turnstile yang sama dengan formulir kontak (Pesan Masuk → Tracking & Konfigurasi
 * Lead). Setelah lolos, pengunjung mendapat tiket bertanda tangan (HMAC, terikat IP) yang berlaku
 * 30 menit, jadi verifikasi tidak diminta di setiap pertanyaan.
 */
class HumanCheck
{
    private const PASS_TTL = 30 * MINUTE_IN_SECONDS;

    /**
     * @return array{site: string, secret: string}|null Null bila Turnstile belum diatur.
     */
    public static function keys(): ?array
    {
        $config = \App\fds_get_tracking_config();
        $site   = (string) ($config['turnstile_site_key'] ?? '');
        $secret = (string) ($config['turnstile_secret_key'] ?? '');

        return $site !== '' && $secret !== '' ? ['site' => $site, 'secret' => $secret] : null;
    }

    public static function verifyToken(string $token, string $ip, string $secret): bool
    {
        if ($token === '' || strlen($token) > 2048) {
            return false;
        }
        $response = wp_remote_post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
            'timeout' => 5,
            'body'    => ['secret' => $secret, 'response' => $token, 'remoteip' => $ip],
        ]);
        if (is_wp_error($response)) {
            return false;
        }
        $body = json_decode((string) wp_remote_retrieve_body($response), true);

        return is_array($body) && !empty($body['success']);
    }

    /** Tiket "kedaluwarsa.tanda-tangan" untuk IP ini. */
    public static function issuePass(string $ip): string
    {
        $expires = time() + self::PASS_TTL;

        return $expires . '.' . self::sign($expires, $ip);
    }

    public static function passValid(string $pass, string $ip): bool
    {
        if (!preg_match('/^(\d{10})\.([a-f0-9]{64})$/', $pass, $m)) {
            return false;
        }

        return (int) $m[1] >= time() && hash_equals(self::sign((int) $m[1], $ip), $m[2]);
    }

    private static function sign(int $expires, string $ip): string
    {
        return hash_hmac('sha256', $expires . '|' . ClientIp::bucket($ip), wp_salt('auth'));
    }
}
