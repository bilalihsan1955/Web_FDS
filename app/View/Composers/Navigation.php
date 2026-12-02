<?php

namespace App\View\Composers;

use App\Drone\MegaMenu;
use Roots\Acorn\View\Composer;

/**
 * Data navbar, mega menu (Produk & Layanan), dan menu seluler di layout utama.
 *
 * override() dipakai agar nilai di sini menang atas variabel bernama sama dari template anak.
 */
class Navigation extends Composer
{
    protected static $views = ['layouts.app'];

    /** Subjudul ringkas sektor di mega menu Layanan. */
    private const SECTOR_SHORT_SUB = [
        'pertambangan'         => 'Survei LiDAR, stockpile & topografi',
        'perkebunan-pertanian' => 'Spraying presisi & pemetaan lahan',
        'kehutanan-lingkungan' => 'Pemetaan vegetasi, karbon & reklamasi',
        'energi-infrastruktur' => 'Inspeksi aset & koridor infrastruktur',
        'perencanaan'          => 'Ortomosaik, DTM & survei kawasan',
        'bencana-lingkungan'   => 'Pemetaan cepat & asesmen pascabencana',
    ];

    /** Subjudul ringkas kategori layanan di mega menu Layanan. */
    private const CATEGORY_SHORT_SUB = [
        'jasa-foto-udara-lidar'            => 'Ortomosaik, DTM/DSM & point cloud 3D',
        'jasa-multispectral-hyperspectral' => 'Analisis spektral & kesehatan vegetasi',
        'pelatihan-sertifikasi'            => 'Sertifikasi pilot & bootcamp operasional',
    ];

    protected function override()
    {
        $brand  = \App\fds_get_navbar_brand();
        $clean  = static fn ($value): string => MegaMenu::clean($value);
        $menu   = MegaMenu::data();
        $groups = $menu['menu_groups'];

        return array_merge(
            [
                'fds_nav_clean'   => $clean,
                'nb_brand'        => $brand,
                'menu_groups'     => $groups,
                'footer_drones'   => $menu['footer_drones'],
                'primary_group'   => $groups[0] ?? null,
                'secondary_group' => $groups[1] ?? null,
                'other_groups'    => array_slice($groups, 2),
            ],
            $this->labels($brand, $clean),
            $this->logo($brand, $clean),
            $this->links($brand),
            $this->layananMenu($brand)
        );
    }

    private function labels(array $brand, callable $clean): array
    {
        $label = static fn (string $key, string $default): string => $clean((string) ($brand[$key] ?? $default));
        $more  = $label('menu_prod_more_prefix', '+ Lihat {count} lainnya');

        return [
            'nb_brand_text'    => $label('brand_text', 'Full Drone Solutions'),
            'nb_cta_text'      => $label('cta_text', 'Konsultasi Drone'),
            'nb_skip_label'    => $label('skip_to_content_label', 'Lewati ke konten utama'),
            'nb_home_label'    => $label('nav_home_label', 'Beranda'),
            'nb_produk_label'  => $label('nav_produk_label', 'Produk'),
            'nb_layanan_label' => $label('nav_layanan_label', 'Layanan'),
            'nb_about_label'   => $label('nav_about_label', 'Tentang Kami'),
            'nb_blog_label'    => $label('nav_blog_label', 'Blog'),
            'nb_kontak_label'  => $label('nav_kontak_label', 'Kontak'),
            'nb_mob_prod_t'    => $label('mobile_prod_title', 'Produk Drone'),
            'nb_mob_prod_all'  => $label('mobile_prod_all_label', 'Semua Produk Drone'),
            'nb_mob_compare'   => $label('mobile_prod_compare_lbl', 'Bandingkan Semua Model'),
            'nb_mob_layanan_t' => $label('mobile_layanan_title', 'Layanan'),
            'nb_more_tpl'      => $more,
            'nb_more_text'     => static fn (int $count): string => strpos($more, '{count}') !== false
                ? str_replace('{count}', (string) $count, $more)
                : trim($more . ' ' . $count),
        ];
    }

    /**
     * Alt, tinggi, dan lebar logo navbar (lebar proporsional dari ukuran asli
     * agar ruang logo sudah disiapkan sebelum gambar termuat).
     */
    private function logo(array $brand, callable $clean): array
    {
        $text   = $clean((string) ($brand['brand_text'] ?? 'Full Drone Solutions'));
        $height = max(16, (int) ($brand['logo_height'] ?? 28));
        $dims   = !empty($brand['has_logo']) ? fds_img_dimensions((string) ($brand['logo_url'] ?? '')) : [];

        return [
            'nb_logo_alt'  => fds_scrub_legacy_text($text !== '' ? $text : 'Full Drone Solutions', true, true, true),
            'nb_logo_h'    => $height,
            'nb_logo_dims' => $dims,
            'nb_logo_w'    => !empty($dims) ? min(220, (int) round($height * $dims[0] / max(1, $dims[1]))) : 0,
        ];
    }

    /**
     * Status aktif menu & tujuan tombol CTA / Bandingkan.
     */
    private function links(array $brand): array
    {
        $ctaRaw     = trim((string) ($brand['cta_url'] ?? ''));
        $compareRaw = trim((string) ($brand['menu_prod_compare_url'] ?? ''));

        return [
            'is_active_home'    => is_front_page() && !is_home(),
            'is_active_produk'  => is_page('produk') || is_singular('drone') || is_page('bandingkan') || is_tax('kategori_drone'),
            'is_active_layanan' => is_page('layanan') || is_singular('layanan') || \App\fds_get_current_layanan_context() !== null,
            'is_active_about'   => is_page('tentang-kami') || is_page('tentang-kami-2') || is_page('about') || is_page('about-2') || is_page('about-us'),
            'is_active_blog'    => is_home() || is_page('blog') || (is_single() && get_post_type() === 'post') || is_category() || is_tag(),
            'is_active_kontak'  => is_page('kontak') || is_page('contact') || is_page('hubungi-kami'),
            'nb_cta_raw'        => $ctaRaw,
            'nb_cta_href'       => ($ctaRaw === '' || preg_match('#/\#kontak/?$#i', $ctaRaw) || $ctaRaw === '#kontak')
                ? home_url('/kontak/#hubungi-form')
                : $ctaRaw,
            'raw_compare_url'   => $compareRaw,
            'compare_href'      => ($compareRaw === '' || preg_match('#/bandingkan$#i', $compareRaw))
                ? home_url('/bandingkan/')
                : $compareRaw,
        ];
    }

    /**
     * Pane Layanan (single source of truth: Hub, 6 Sektor Industri & 3 Kategori Layanan).
     */
    private function layananMenu(array $brand): array
    {
        return [
            'menu_sectors'          => \App\fds_get_layanan_sectors(),
            'menu_categories'       => \App\fds_get_layanan_categories(),
            'menu_ui'               => \App\fds_get_layanan_ui_texts(),
            'menu_layanan_cta_href' => trim((string) ($brand['menu_layanan_cta_url'] ?? '')) ?: home_url('/kontak/#hubungi-form'),
            'menu_sector_short_sub' => self::SECTOR_SHORT_SUB,
            'menu_cat_short_sub'    => self::CATEGORY_SHORT_SUB,
        ];
    }
}
