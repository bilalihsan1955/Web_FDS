<?php

namespace App\Chatbot;

/**
 * Titik pasang modul chatbot (dipanggil dari ThemeServiceProvider::boot()).
 */
class Chatbot
{
    public static function register(): void
    {
        add_action('rest_api_init', [RestController::class, 'register']);
        if (is_admin()) {
            AdminPage::register();
        }
    }

    /**
     * Data widget untuk layout, atau null bila chatbot nonaktif (widget tidak dirender sama sekali).
     *
     * @return array{endpoint: string, welcome: string, model: string, actions: string}|null
     */
    public static function widget(): ?array
    {
        $settings = Settings::get();
        if (empty($settings['enabled'])) {
            return null;
        }

        return [
            'endpoint' => RestController::url(),
            'welcome'  => (string) $settings['welcome'],
            'model'    => (string) $settings['model'],
            // Tombol kontak cadangan saat server chat tidak terjangkau sama sekali.
            'actions'  => (string) wp_json_encode(Actions::build('', '', true)),
        ];
    }
}
