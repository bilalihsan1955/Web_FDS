<?php

namespace App\View\Composers;

use App\Drone\HomepageLineup;
use Roots\Acorn\View\Composer;

/**
 * Data section beranda: hero, mitra, solusi industri, keunggulan (bento), produk, layanan, newsroom.
 * Data section kontak ada di HomeContact.
 *
 * override() dipakai agar nilai di sini menang atas variabel bernama sama, sama seperti
 * dulu saat template menulis variabelnya sendiri di blok @php.
 */
class FrontPage extends Composer
{
    protected static $views = ['front-page'];

    private const SECTOR_IMAGES = [
        'pertambangan'         => 'pertambangan.webp',
        'perkebunan-pertanian' => 'perkebunan-pertanian.webp',
        'kehutanan-lingkungan' => 'kehutanan-lingkungan.webp',
        'energi-infrastruktur' => 'energi-infrastruktur.webp',
        'perencanaan'          => 'perencanaan.webp',
        'bencana-lingkungan'   => 'bencana-lingkungan.webp',
    ];

    private array $hp = [];

    protected function override()
    {
        $this->hp = \App\fds_get_homepage_content();

        return array_merge(
            [
                'hp'           => $this->hp,
                'fds_clean'    => static fn ($text): string => self::clean($text),
                'fds_hp_scrub' => static fn ($text, bool $allowTkdn = true, bool $allowSni = true, bool $allowIso = true): string => self::scrub($text, $allowTkdn, $allowSni, $allowIso),
                'hero_slides'  => \App\fds_get_hero_slides(),
            ],
            $this->mitra(),
            $this->solusi(),
            $this->keunggulan(),
            $this->produk(),
            $this->layanan(),
            ['recent_posts' => get_posts(['numberposts' => 7, 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC'])]
        );
    }

    public static function clean($text): string
    {
        return fds_clean_string((string) $text);
    }

    public static function scrub($text, bool $allowTkdn = true, bool $allowSni = true, bool $allowIso = true): string
    {
        return fds_scrub_legacy_text(self::clean($text), $allowTkdn, $allowSni, $allowIso);
    }

    /** Label dari Konten Beranda, dibersihkan; kosong → teks bawaan. */
    private function label(string $key, string $default): string
    {
        return trim(self::scrub($this->hp[$key] ?? '')) ?: $default;
    }

    /** Gambar dari Konten Beranda; kosong atau Unsplash lama → gambar lokal tema. */
    private static function localImage(string $raw, string $default): string
    {
        $raw = trim($raw);

        return ($raw !== '' && stripos($raw, 'unsplash.com') === false) ? $raw : $default;
    }

    private function mitra(): array
    {
        $posts = get_posts(['post_type' => 'mitra', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC']);
        $title = $this->hp['mitra_heading'] ?? 'Dipercaya oleh Lembaga Nasional & Internasional';
        if (mb_strtoupper($title) === $title && mb_strlen($title) > 5) {
            $title = 'Dipercaya oleh Lembaga Nasional & Internasional';
        }

        return [
            'mitra_posts'     => $posts,
            'mitra_with_logo' => array_filter($posts, static fn ($m) => get_the_post_thumbnail_url($m->ID, 'medium')),
            'mitra_title'     => $title,
        ];
    }

    private function solusi(): array
    {
        $data  = \App\fds_get_solusi_data();
        $views = [];
        foreach (array_values((array) ($data['cards'] ?? [])) as $card) {
            $href  = !empty($card['link_url']) ? $card['link_url'] : home_url('/layanan/');
            $slug  = trim((string) basename(parse_url((string) $href, PHP_URL_PATH) ?: ''), '/');
            $local = get_template_directory_uri() . '/public/images/sectors/' . (self::SECTOR_IMAGES[$slug] ?? 'perencanaan.webp');
            $cta   = trim((string) ($card['link_text'] ?? ''));

            $views[] = [
                'href'    => $href,
                'img_url' => \fds_optimized_img_url(self::localImage((string) ($card['image'] ?? ''), $local), 'large'),
                'alt_raw' => !empty($card['image_alt']) ? $card['image_alt'] : ($card['title'] ?? ''),
                'cta_lbl' => $cta !== '' ? $cta : 'Pelajari solusi sektor',
            ];
        }

        return ['solusi_data' => $data, 'solusi_card_views' => $views];
    }

    /** Kartu bento #keunggulan: gambar, statistik, deskripsi, dan chip sektor. */
    private function keunggulan(): array
    {
        $hp    = $this->hp;
        $theme = get_template_directory_uri();

        $card6StatRaw = trim((string) ($hp['keunggulan_card6_stat'] ?? ''));
        $card6DescRaw = trim((string) ($hp['keunggulan_card6_desc'] ?? ''));
        $chips        = array_values(array_filter(
            array_map('trim', explode(',', (string) ($hp['keunggulan_card7_chips'] ?? 'Agri, Mapping, Inspeksi, Tambang, Hutan, BUMN'))),
            static fn ($s) => $s !== ''
        ));

        return [
            'card1_final_img' => self::localImage((string) ($hp['keunggulan_card1_img'] ?? fds_img('keunggulan', '')), $theme . '/public/images/site/workshop-deltav.webp'),
            'card2_img'       => self::localImage((string) ($hp['keunggulan_card2_img'] ?? ''), $theme . '/public/images/bangga-buatan-indonesia.svg'),
            'card2_desc_text' => self::scrub($hp['keunggulan_card2_desc'] ?? 'Sertifikat resmi TKDN + BMP untuk seluruh model drone pertanian seri FERTO. Memenuhi prioritas belanja pemerintah di e-Katalog LKPP.'),
            'card6_img'       => self::localImage((string) ($hp['keunggulan_card6_img'] ?? ''), $theme . '/public/images/site/about-team.webp'),
            'card6_stat'      => ($card6StatRaw !== '' && $card6StatRaw !== '2012') ? self::scrub($card6StatRaw) : '2019',
            'card6_desc'      => ($card6DescRaw === '' || preg_match('/sejak\s*(?:tahun\s*)?2012|\b2012\b/i', $card6DescRaw))
                ? 'Berpengalaman di industri UAV dengan rekayasa lokal Indonesia, resmi berbadan hukum PT sejak 2019.'
                : self::scrub($card6DescRaw),
            'chips_arr'       => !empty($chips) ? $chips : ['Agri', 'Mapping', 'Inspeksi', 'Tambang', 'Hutan', 'BUMN'],
        ];
    }

    private function produk(): array
    {
        $filterAll = $this->label('produk_filter_all', 'Semua');
        $lineup    = HomepageLineup::build($filterAll);

        $usp = [];
        for ($i = 1; $i <= 4; $i++) {
            $num = trim((string) ($this->hp["produk_stat{$i}_num"] ?? ''));
            if ($num === '2012') {
                $num = $i === 4 ? 'Nasional' : '2019';
            }
            $lbl = trim((string) ($this->hp["produk_stat{$i}_lbl"] ?? ''));
            if ($num !== '' || $lbl !== '') {
                $usp[] = ['num' => self::scrub($num), 'lbl' => self::scrub($lbl)];
            }
        }

        return [
            'hp_compare_text'    => $this->label('produk_compare_text', 'Bandingkan Model'),
            'hp_catalog_text'    => $this->label('produk_catalog_text', 'Lihat Semua Katalog'),
            'hp_filter_all'      => $filterAll,
            'hp_row_detail_text' => $this->label('produk_row_detail_text', 'Detail'),
            'hp_prod_empty_text' => $this->label('produk_empty_text', 'Produk kategori ini akan segera hadir.'),
            'hp_prod_empty_cta'  => $this->label('produk_empty_cta_text', 'Hubungi Tim Sales FDS'),
            'categories'         => $lineup['categories'],
            'products'           => $lineup['products'],
            'global_drone_icon'  => \App\fds_get_drone_icon(),
            'usp_stats_list'     => $usp,
            'total_usp_stats'    => count($usp),
        ];
    }

    private function layanan(): array
    {
        return [
            'layanan_items'          => \App\fds_get_layanan_items(),
            'layanan_cta_href'       => trim((string) ($this->hp['layanan_cta_url'] ?? '')) ?: home_url('/layanan/'),
            'hp_layanan_detail_text' => $this->label('layanan_detail_text', 'Lihat Detail'),
        ];
    }
}
