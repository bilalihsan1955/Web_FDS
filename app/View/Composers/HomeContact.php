<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

/**
 * Data section #kontak beranda: kontak global, peta, label formulir inquiry, dan Turnstile.
 */
class HomeContact extends Composer
{
    protected static $views = ['front-page'];

    private const DEFAULT_ADDRESS = 'Jl. Lukito Harjo No.10, Mulungan Kulon, Sendangadi, Kec. Mlati, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55285';
    private const DEFAULT_MAPS    = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4859.550770370755!2d110.35575187584948!3d-7.733164692285225!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a59ea1c47127b%3A0xd9a7f206f6f28d07!2sFull%20Drone%20Solutions!5e1!3m2!1sid!2sid!4v1787546079011!5m2!1sid!2sid';

    /** Label formulir: [variabel view, key Konten Beranda, teks bawaan]. */
    private const FORM_LABELS = [
        ['hp_fname_lbl', 'kontak_form_fname_lbl', 'Nama Depan'],
        ['hp_fname_ph', 'kontak_form_fname_ph', 'Nama depan'],
        ['hp_lname_lbl', 'kontak_form_lname_lbl', 'Nama Belakang'],
        ['hp_lname_ph', 'kontak_form_lname_ph', 'Nama belakang'],
        ['hp_company_lbl', 'kontak_form_company_lbl', 'Perusahaan / Instansi'],
        ['hp_company_ph', 'kontak_form_company_ph', 'Nama perusahaan / instansi'],
        ['hp_email_lbl', 'kontak_form_email_lbl', 'Email Bisnis'],
        ['hp_email_ph', 'kontak_form_email_ph', 'nama@perusahaan.com'],
        ['hp_phone_lbl', 'kontak_form_phone_lbl', 'Nomor Telepon / WhatsApp'],
        ['hp_phone_ph', 'kontak_form_phone_ph', 'Nomor telepon / WhatsApp'],
        ['hp_msg_lbl', 'kontak_form_msg_lbl', 'Kebutuhan Anda'],
        ['hp_msg_ph', 'kontak_form_msg_ph', 'Jelaskan kebutuhan armada drone, layanan, atau pertanyaan teknis Anda...'],
        ['hp_map_title', 'kontak_map_title', 'Lokasi Full Drone Solutions Sleman Yogyakarta'],
        ['hp_loading_txt', 'kontak_form_loading', 'Mengirim Pesan...'],
    ];

    protected function override()
    {
        $hp      = \App\fds_get_homepage_content();
        $global  = \App\fds_get_global_contact();
        $track   = \App\fds_get_tracking_config();
        $tsKey   = $track['turnstile_site_key'] ?? '';
        $tsSec   = $track['turnstile_secret_key'] ?? '';
        $formNote = trim(FrontPage::scrub($hp['kontak_form_note'] ?? ''));
        // Klaim SLA respons yang tidak terverifikasi (AGENTS Rule 13) diganti teks netral.
        if ($formNote !== '' && preg_match('/1[×x]24|48\s*jam|24\s*jam/i', $formNote)) {
            $formNote = 'Tim kami merespons pada hari kerja Senin–Sabtu. Data perusahaan Anda terlindungi.';
        }

        $data = [
            'global_c'           => $global,
            'c_phone'            => $global['phone'] ?? ($hp['kontak_phone'] ?? '+62 8112 748 882'),
            'c_email'            => $global['email'] ?? ($hp['kontak_email'] ?? 'marketing@fulldronesolutions.com'),
            'c_address'          => $global['address'] ?? ($hp['kontak_address'] ?? self::DEFAULT_ADDRESS),
            'c_wa_link'          => $global['wa_link'] ?? ($hp['kontak_wa_link'] ?? 'https://wa.me/628112748882'),
            'c_maps'             => $global['maps_url'] ?? ($hp['kontak_maps'] ?? self::DEFAULT_MAPS),
            'show_map_home'      => isset($global['show_map_home'])
                ? (bool) $global['show_map_home']
                : (isset($hp['show_map_home']) ? (bool) $hp['show_map_home'] : (bool) get_option('fds_show_map_home', 1)),
            '_fds_home_track'    => $track,
            '_fds_home_ts_key'   => $tsKey,
            '_fds_home_ts_sec'   => $tsSec,
            '_fds_home_use_ts'   => ($tsKey !== '' && $tsSec !== ''),
            'home_form_note_raw' => $formNote,
        ];

        foreach (self::FORM_LABELS as [$var, $key, $default]) {
            $data[$var] = trim(FrontPage::scrub($hp[$key] ?? '')) ?: $default;
        }

        return $data;
    }
}
