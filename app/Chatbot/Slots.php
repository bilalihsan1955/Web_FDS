<?php

namespace App\Chatbot;

/**
 * Batas jumlah pertanyaan yang diproses model bersamaan (semaphore lintas proses PHP).
 *
 * Memakai kunci bernama MySQL (GET_LOCK): atomik, berlaku untuk semua proses PHP yang memakai
 * database yang sama, dan otomatis lepas bila proses PHP berhenti. Bila semua slot terpakai,
 * permintaan langsung ditolak (tidak menunggu) supaya proses PHP tidak tertahan dan situs tetap
 * melayani halaman lain. Widget lalu mencoba lagi beberapa detik kemudian.
 */
class Slots
{
    private ?string $held = null;

    public function __construct(private int $capacity) {}

    public function acquire(): bool
    {
        global $wpdb;
        for ($i = 1; $i <= max(1, $this->capacity); $i++) {
            $name = self::lockName("slot{$i}");
            $got  = $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $name));
            if ($got === null) {
                // Server DB menolak kunci bernama: jangan blokir pengunjung, cukup catat.
                error_log('[FDS Chatbot] GET_LOCK tidak tersedia; batas antrean tidak aktif.');

                return true;
            }
            if ((string) $got === '1') {
                $this->held = $name;
                register_shutdown_function([$this, 'release']);

                return true;
            }
        }

        return false;
    }

    public function release(): void
    {
        if ($this->held === null) {
            return;
        }
        global $wpdb;
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $this->held));
        $this->held = null;
    }

    /**
     * Nama kunci unik per situs: kunci MySQL berlaku untuk seluruh server DB (maks. 64 karakter).
     */
    public static function lockName(string $suffix): string
    {
        global $wpdb;

        return 'fds_chat_' . substr(md5($wpdb->dbname . '|' . $wpdb->prefix), 0, 10) . '_' . $suffix;
    }
}
