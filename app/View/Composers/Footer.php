<?php

namespace App\View\Composers;

use App\Drone\MegaMenu;
use Roots\Acorn\View\Composer;

/**
 * Data footer global (kolom tautan, logo sertifikasi/mitra, info perusahaan).
 *
 * override() dipakai agar nilai di sini menang atas variabel bernama sama dari template anak.
 */
class Footer extends Composer
{
    protected static $views = ['layouts.app'];

    protected function override()
    {
        $data   = \App\fds_get_footer_data();
        $ui     = \App\fds_get_layanan_ui_texts();
        $text   = static fn (string $key, string $default): string => MegaMenu::clean((string) ($data[$key] ?? $default));
        $prefix = static fn (string $key, string $default): string => self::withTrailingSpace($text($key, $default));

        return [
            'footer_data'        => $data,
            'footer_logos'       => \App\fds_get_footer_logos(),
            'footer_logo_height' => intval(get_option('fds_footer_logo_height', 28)) ?: 28,
            'f_col1_title'       => $text('footer_col1_title', 'Produk Drone'),
            'f_col1_all'         => $text('footer_col1_all_label', 'Semua Produk UAV (Katalog)'),
            'f_col2_title'       => !empty($data['footer_col2_title'])
                ? MegaMenu::clean((string) $data['footer_col2_title'])
                : MegaMenu::clean((string) ($ui['footer_layanan_heading'] ?? 'Layanan')),
            'f_col2_all'         => !empty($data['footer_col2_all_label'])
                ? MegaMenu::clean((string) $data['footer_col2_all_label'])
                : MegaMenu::clean((string) ($ui['footer_hub_link_text'] ?? 'Semua Layanan UAV (Hub)')),
            'f_col3_title'       => $text('footer_col3_title', 'Perusahaan'),
            'f_about_lbl'        => $text('footer_about_label', 'Tentang PT Karya Solusi Angkasa'),
            'f_sector_prefix'    => $prefix('footer_sector_prefix', 'Solusi '),
            'f_blog_lbl'         => $text('footer_blog_label', 'Newsroom & Riset'),
            'f_govt_lbl'         => $text('footer_layanan_govt_label', 'Pemerintah, BUMN & Korporasi'),
            'f_col4_title'       => $text('footer_col4_title', 'Dukungan'),
            'f_kontak_lbl'       => $text('footer_kontak_label', 'Hubungi Tim Sales & Engineering'),
            'f_workshop_lbl'     => $text('footer_workshop_label', 'Workshop & Demo Unit Yogyakarta'),
            'f_rfp_lbl'          => $text('footer_rfp_label', 'Permintaan Penawaran & RFP'),
            'f_tel_prefix'       => $prefix('footer_tel_prefix', 'Tel: '),
            'f_email_prefix'     => $prefix('footer_email_prefix', 'Email: '),
            'f_privacy_lbl'      => $text('footer_privacy_label', 'Kebijakan Privasi'),
            'f_terms_lbl'        => $text('footer_terms_label', 'Ketentuan Layanan'),
            'f_company'          => $text('company_name', 'PT Karya Solusi Angkasa (Full Drone Solutions)'),
            'f_address'          => preg_replace('/(?<!\s)\R/u', " \n", $text('address', 'Jl. Lukito Harjo No.10, Mulungan Kulon, Sendangadi, Kec. Mlati, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55285')),
            'f_phone'            => $text('phone', ''),
            'f_email'            => $text('email', ''),
            'f_copyright'        => $text('copyright', 'Copyright © ' . date('Y') . ' PT Karya Solusi Angkasa (Full Drone Solutions). Hak cipta dilindungi.'),
        ];
    }

    private static function withTrailingSpace(string $value): string
    {
        return ($value !== '' && substr($value, -1) !== ' ') ? $value . ' ' : $value;
    }
}
