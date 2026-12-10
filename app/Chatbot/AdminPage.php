<?php

namespace App\Chatbot;

/**
 * WP Admin → Pesan Masuk → Chatbot AI: aktif/nonaktif, server Ollama, model, sapaan, dan uji koneksi.
 * HTML-nya ada di resources/views/admin/chatbot.blade.php (Rule 18: logika tidak mencetak HTML).
 */
class AdminPage
{
    public const SLUG        = 'fds-chatbot-settings';
    private const CAPABILITY = 'manage_options';
    private const TEST_KEY   = 'fds_chatbot_test_result';

    public static function register(): void
    {
        add_action('admin_menu', static function (): void {
            add_submenu_page(
                'edit.php?post_type=fds_inquiry',
                'Chatbot AI',
                'Chatbot AI',
                self::CAPABILITY,
                self::SLUG,
                [self::class, 'render'],
            );
        });
        add_action('admin_post_fds_chatbot_save', [self::class, 'save']);
        add_action('admin_post_fds_chatbot_test', [self::class, 'test']);
    }

    public static function render(): void
    {
        if (!current_user_can(self::CAPABILITY)) {
            return;
        }
        $settings  = Settings::get();
        $installed = (new OllamaClient())->models();
        $models    = array_unique(array_merge(array_keys(Settings::SUGGESTED_MODELS), $installed, [$settings['model']]));

        echo \Roots\view('admin.chatbot', [
            'settings'      => $settings,
            'models'        => $models,
            'installed'     => $installed,
            'suggested'     => Settings::SUGGESTED_MODELS,
            'url_locked'    => defined('FDS_OLLAMA_URL'),
            'saved'         => isset($_GET['updated']),
            'test'          => get_transient(self::TEST_KEY . '_' . get_current_user_id()) ?: null,
            'action_url'    => admin_url('admin-post.php'),
            'endpoint'      => RestController::url(),
        ])->render();
    }

    public static function save(): void
    {
        self::guard('fds_chatbot_save');
        Settings::save(wp_unslash($_POST['fds_chatbot'] ?? []));
        self::back(['updated' => 1]);
    }

    /**
     * Kirim satu pertanyaan pendek ke model aktif dan simpan hasilnya untuk ditampilkan.
     */
    public static function test(): void
    {
        self::guard('fds_chatbot_test');
        if (function_exists('set_time_limit')) {
            @set_time_limit(180);
        }
        try {
            $answer = (new Assistant(new OllamaClient()))->reply([
                ['role' => 'user', 'content' => 'Halo, apa saja produk drone pertanian Full Drone Solutions?'],
            ]);
            $result = ['ok' => true] + $answer;
        } catch (\Throwable $e) {
            $result = ['ok' => false, 'reply' => $e->getMessage(), 'model' => Settings::get()['model'], 'seconds' => 0];
        }
        set_transient(self::TEST_KEY . '_' . get_current_user_id(), $result, 10 * MINUTE_IN_SECONDS);
        self::back();
    }

    private static function guard(string $action): void
    {
        if (!current_user_can(self::CAPABILITY)) {
            wp_die('Akses ditolak.', 'Akses ditolak', ['response' => 403]);
        }
        check_admin_referer($action);
    }

    private static function back(array $args = []): void
    {
        wp_safe_redirect(add_query_arg(array_merge(['post_type' => 'fds_inquiry', 'page' => self::SLUG], $args), admin_url('edit.php')));
        exit;
    }
}
