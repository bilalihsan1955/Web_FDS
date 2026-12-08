<?php

namespace App\Chatbot;

/**
 * Endpoint publik POST /wp-json/fds/v1/chat untuk widget chatbot.
 *
 * Proteksi: hanya aktif bila chatbot diaktifkan, hanya menerima permintaan dari domain situs
 * sendiri (Origin/Referer), dan dibatasi per IP (per menit & per hari). Tidak memakai nonce
 * karena halaman di-cache LiteSpeed (nonce basi) dan endpoint ini tidak mengubah data.
 */
class RestController
{
    public const NAMESPACE  = 'fds/v1';
    public const ROUTE      = '/chat';
    private const PER_MINUTE = 10;
    private const PER_DAY    = 120;

    public static function register(): void
    {
        register_rest_route(self::NAMESPACE, self::ROUTE, [
            'methods'             => 'POST',
            'callback'            => [self::class, 'handle'],
            'permission_callback' => '__return_true',
        ]);
    }

    public static function url(): string
    {
        return rest_url(self::NAMESPACE . self::ROUTE);
    }

    public static function handle(\WP_REST_Request $request): \WP_REST_Response
    {
        if (!Settings::enabled()) {
            return self::error('Chatbot sedang tidak aktif.', 404);
        }
        if (!self::sameSite($request)) {
            return self::error('Permintaan ditolak.', 403);
        }
        if (!self::withinRateLimit()) {
            return self::error('Terlalu banyak pertanyaan dalam waktu singkat. Silakan coba lagi sebentar lagi.', 429);
        }

        // Model di CPU bisa butuh >30 detik; di Windows batas eksekusi PHP dihitung dengan jam dinding.
        if (function_exists('set_time_limit')) {
            @set_time_limit(180);
        }

        $messages = $request->get_json_params()['messages'] ?? null;
        if (!is_array($messages)) {
            return self::error('Format pesan tidak valid.', 400);
        }

        try {
            $answer = (new Assistant(new OllamaClient()))->reply($messages);
        } catch (\InvalidArgumentException $e) {
            return self::error($e->getMessage(), 400);
        } catch (\RuntimeException $e) {
            error_log('[FDS Chatbot] ' . $e->getMessage());

            return self::error('Asisten sedang tidak tersedia. Silakan hubungi tim kami lewat formulir kontak atau WhatsApp.', 503);
        }

        $response = new \WP_REST_Response($answer, 200);
        $response->header('Cache-Control', 'no-store');

        return $response;
    }

    private static function error(string $message, int $status): \WP_REST_Response
    {
        $response = new \WP_REST_Response(['error' => $message], $status);
        $response->header('Cache-Control', 'no-store');

        return $response;
    }

    /**
     * Origin (atau Referer bila Origin kosong) harus berasal dari host situs ini.
     */
    private static function sameSite(\WP_REST_Request $request): bool
    {
        $source = (string) ($request->get_header('origin') ?: $request->get_header('referer'));
        $host   = (string) wp_parse_url($source, PHP_URL_HOST);

        return $host !== '' && strcasecmp($host, (string) wp_parse_url(home_url(), PHP_URL_HOST)) === 0;
    }

    private static function withinRateLimit(): bool
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        foreach ([['m', self::PER_MINUTE, MINUTE_IN_SECONDS, gmdate('YmdHi')], ['d', self::PER_DAY, DAY_IN_SECONDS, gmdate('Ymd')]] as [$kind, $limit, $ttl, $bucket]) {
            $key   = 'fds_chat_rl_' . $kind . '_' . md5($ip . '|' . $bucket);
            $count = (int) get_transient($key);
            if ($count >= $limit) {
                return false;
            }
            set_transient($key, $count + 1, $ttl);
        }

        return true;
    }
}
