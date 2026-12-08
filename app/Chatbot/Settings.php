<?php

namespace App\Chatbot;

/**
 * Pengaturan chatbot AI (opsi `fds_chatbot_settings`, diubah di WP Admin → Pesan Masuk → Chatbot AI).
 *
 * Default NONAKTIF di produksi/staging: tema yang dideploy ke hosting tanpa server Ollama tidak
 * menampilkan widget apa pun sampai admin mengaktifkannya. Di lingkungan `local`/`development`
 * (WP_ENVIRONMENT_TYPE, mis. Local by Flywheel), tempat Ollama Docker berjalan di 127.0.0.1,
 * default-nya AKTIF. Pengaturan yang sudah disimpan di WP Admin selalu menang.
 * Konstanta `FDS_OLLAMA_URL` di wp-config.php (opsional) mengunci alamat server Ollama per lingkungan.
 */
class Settings
{
    public const OPTION = 'fds_chatbot_settings';

    /** Model yang disarankan untuk dipilih di WP Admin (tag Ollama → label). */
    public const SUGGESTED_MODELS = [
        'qwen3.5:4b'     => 'Qwen3.5 4B — disarankan (±17 token/detik di CPU)',
        'deepseek-r1:8b' => 'DeepSeek-R1 8B — lambat & selalu "berpikir"; tidak disarankan untuk chatbot publik',
    ];

    public static function defaults(): array
    {
        return [
            'enabled'     => in_array(wp_get_environment_type(), ['local', 'development'], true),
            'ollama_url'  => 'http://127.0.0.1:11434',
            'model'       => 'qwen3.5:4b',
            'welcome'     => 'Halo, saya asisten virtual Full Drone Solutions. Silakan tanya soal drone FERTO, DELTAV, DELFRO, layanan pemetaan, atau pelatihan pilot.',
            'max_tokens'  => 400,
            'temperature' => 0.3,
        ];
    }

    public static function get(): array
    {
        $saved    = get_option(self::OPTION, []);
        $settings = array_merge(self::defaults(), is_array($saved) ? $saved : []);
        if (defined('FDS_OLLAMA_URL') && is_string(FDS_OLLAMA_URL) && FDS_OLLAMA_URL !== '') {
            $settings['ollama_url'] = FDS_OLLAMA_URL;
        }

        return $settings;
    }

    public static function enabled(): bool
    {
        return (bool) self::get()['enabled'];
    }

    /**
     * Simpan input form admin yang sudah disanitasi.
     */
    public static function save(array $input): void
    {
        $defaults = self::defaults();
        $url      = esc_url_raw(trim((string) ($input['ollama_url'] ?? '')));
        $model    = preg_replace('/[^a-z0-9._:\-\/]/i', '', (string) ($input['model'] ?? ''));
        $welcome  = sanitize_textarea_field((string) ($input['welcome'] ?? ''));

        update_option(self::OPTION, [
            'enabled'     => !empty($input['enabled']),
            'ollama_url'  => $url !== '' ? untrailingslashit($url) : $defaults['ollama_url'],
            'model'       => $model !== '' ? $model : $defaults['model'],
            'welcome'     => $welcome !== '' ? $welcome : $defaults['welcome'],
            'max_tokens'  => max(64, min(2048, (int) ($input['max_tokens'] ?? $defaults['max_tokens']))),
            'temperature' => max(0.0, min(1.5, (float) ($input['temperature'] ?? $defaults['temperature']))),
        ], true);
    }
}
