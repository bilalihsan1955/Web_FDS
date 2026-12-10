<?php

namespace App\Chatbot;

use App\Support\ClientIp;

/**
 * Endpoint publik POST /wp-json/fds/v1/chat untuk widget chatbot.
 *
 * Urutan penjagaan (yang murah lebih dulu, model AI paling akhir):
 * 1. Chatbot aktif, permintaan dari domain situs sendiri (Origin/Referer), format pesan valid.
 * 2. Lonjakan lalu lintas → verifikasi Turnstile (bila kunci Turnstile diatur), lihat HumanCheck.
 * 3. Kuota per IP: 10/menit dan 120/hari (IPv6 per /64), lihat RateLimiter.
 * 4. Jawaban instan (QuickAnswers) atau cache jawaban (AnswerCache): tanpa memanggil model.
 * 5. Slot model (Slots): maksimal N pertanyaan diproses bersamaan; sisanya langsung dijawab
 *    "sedang ramai" (503 + Retry-After) dan widget mencoba lagi, sehingga proses PHP tidak
 *    tertahan dan halaman lain di situs tetap cepat.
 * Tanpa nonce karena halaman di-cache LiteSpeed (nonce basi) dan endpoint ini tidak mengubah data.
 */
class RestController
{
    public const NAMESPACE   = 'fds/v1';
    public const ROUTE       = '/chat';
    private const RETRY_AFTER = 5;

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
        $body     = $request->get_json_params();
        $body     = is_array($body) ? $body : [];
        $messages = $body['messages'] ?? null;
        if (!is_array($messages)) {
            return self::error('Format pesan tidak valid.', 400);
        }
        try {
            $history = Assistant::sanitizeHistory($messages);
        } catch (\InvalidArgumentException $e) {
            return self::error($e->getMessage(), 400);
        }

        $ip    = ClientIp::resolve();
        $extra = [];
        if (RateLimiter::surging(RateLimiter::globalHit())) {
            $check = self::humanCheck($ip, $body);
            if ($check instanceof \WP_REST_Response) {
                return $check;
            }
            $extra = $check;
        }
        $limiter = new RateLimiter($ip);
        if (!$limiter->allowed()) {
            return self::error('Terlalu banyak pertanyaan dalam waktu singkat. Silakan coba lagi sebentar lagi.', 429, $extra);
        }

        return self::answer($history, $limiter, $extra);
    }

    /**
     * @param array<int, array{role: string, content: string}> $history
     * @param array<string, string> $extra Data tambahan untuk widget (mis. tiket verifikasi).
     *
     * Setiap jawaban membawa `actions`: tombol produk/kontak yang dirender widget (lihat Actions).
     */
    private static function answer(array $history, RateLimiter $limiter, array $extra): \WP_REST_Response
    {
        $question = (string) end($history)['content'];
        $quick    = QuickAnswers::match($question);
        if ($quick !== null) {
            $limiter->hit();
            $actions = Actions::build($question, $quick['reply'], $quick['contact']);

            return self::ok(['reply' => $quick['reply'], 'source' => 'quick', 'actions' => $actions] + $extra);
        }

        $settings = Settings::get();
        $cache    = new AnswerCache($settings);
        $key      = $cache->key($history);
        $cached   = $cache->get($key);
        if ($cached !== null) {
            $limiter->hit();

            return self::ok($cached + ['source' => 'cache', 'actions' => Actions::build($question, $cached['reply'])] + $extra);
        }

        $slots = new Slots((int) $settings['max_concurrent']);
        if (!$slots->acquire()) {
            $response = self::error(
                QuickAnswers::fallback('Asisten sedang melayani banyak pertanyaan.'),
                503,
                ['busy' => true, 'retry_after' => self::RETRY_AFTER, 'actions' => Actions::build('', '', true)] + $extra,
            );
            $response->header('Retry-After', (string) self::RETRY_AFTER);

            return $response;
        }

        $limiter->hit();
        if (function_exists('set_time_limit')) {
            @set_time_limit(Settings::REQUEST_TIMEOUT + 30);
        }
        try {
            $answer = (new Assistant(new OllamaClient()))->reply($history);
        } catch (\RuntimeException $e) {
            error_log('[FDS Chatbot] ' . $e->getMessage());

            return self::error(QuickAnswers::fallback('Asisten sedang tidak tersedia.'), 503, ['actions' => Actions::build('', '', true)] + $extra);
        } finally {
            $slots->release();
        }
        $cache->put($key, $answer);

        return self::ok($answer + ['source' => 'model', 'actions' => Actions::build($question, $answer['reply'])] + $extra);
    }

    /**
     * Saat lonjakan: lolos bila membawa tiket valid atau token Turnstile yang valid.
     *
     * @return array<string, string>|\WP_REST_Response Data tambahan (tiket baru) atau respons tantangan.
     */
    private static function humanCheck(string $ip, array $body)
    {
        $keys = HumanCheck::keys();
        if ($keys === null || HumanCheck::passValid((string) ($body['pass'] ?? ''), $ip)) {
            return [];
        }
        $token = (string) ($body['turnstile'] ?? '');
        if ($token !== '' && HumanCheck::verifyToken($token, $ip, $keys['secret'])) {
            return ['pass' => HumanCheck::issuePass($ip)];
        }

        return self::error('Mohon selesaikan verifikasi singkat sebelum melanjutkan.', 403, [
            'challenge' => 'turnstile',
            'sitekey'   => $keys['site'],
        ]);
    }

    private static function ok(array $data): \WP_REST_Response
    {
        $response = new \WP_REST_Response($data, 200);
        $response->header('Cache-Control', 'no-store');

        return $response;
    }

    private static function error(string $message, int $status, array $extra = []): \WP_REST_Response
    {
        $response = new \WP_REST_Response(['error' => $message] + $extra, $status);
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
}
