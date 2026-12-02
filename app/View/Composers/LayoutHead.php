<?php

namespace App\View\Composers;

use Illuminate\Support\Facades\Vite;
use Roots\Acorn\View\Composer;

/**
 * Data untuk <head> layout utama: preload font, preload gambar LCP, favicon & logo brand.
 *
 * Memakai override() (bukan with()) agar nilai di sini selalu menang atas variabel
 * dengan nama sama yang dibawa template anak lewat @extends — sama seperti dulu saat
 * layout menulis variabelnya sendiri di blok @php.
 */
class LayoutHead extends Composer
{
    protected static $views = ['layouts.app'];

    private const FONT_PRELOADS = [
        'resources/fonts/archivo-latin.woff2',
        'resources/fonts/plus-jakarta-sans-latin.woff2',
    ];

    protected function override()
    {
        return [
            'fds_font_preloads' => $this->fontPreloads(),
            'lcp_preload'       => $this->lcpPreload(),
            'nb_brand_head'     => \App\fds_get_navbar_brand(),
        ];
    }

    /**
     * URL build font subset latin. Aset yang belum ada di manifest dilewati
     * (@font-face di CSS tetap memuat font).
     */
    private function fontPreloads(): array
    {
        $urls = [];
        foreach (self::FONT_PRELOADS as $src) {
            try {
                $urls[] = Vite::asset($src);
            } catch (\Throwable $e) {
                // Belum ada di manifest build.
            }
        }

        return $urls;
    }

    /**
     * Gambar hero halaman aktif. URL WAJIB sama dengan src/srcset hero di template,
     * kalau tidak browser mengunduh dua gambar.
     *
     * @return array{href: string, srcset: string, sizes: string}|null
     */
    private function lcpPreload(): ?array
    {
        $theme = get_template_directory_uri();

        if (is_front_page()) {
            $slides = \App\fds_get_hero_slides();
            $url    = !empty($slides[0]['url']) ? fds_optimized_img_url($slides[0]['url'], 'full') : '';

            return $this->preload((string) $url);
        }

        if (is_page_template('template-layanan-hub.blade.php') || is_page('layanan')) {
            $visuals = \App\fds_get_hub_visuals(\App\fds_get_layanan_hub_data());

            return $this->preload(!empty($visuals['hero_img']) ? (string) $visuals['hero_img'] : $theme . '/public/images/site/hero-2.webp');
        }

        if (is_page('produk')) {
            $catalog = \App\fds_get_produk_catalog_content();

            return $this->preload(!empty($catalog['hero_image']) ? (string) $catalog['hero_image'] : $theme . '/public/images/site/hero-1.webp');
        }

        if (is_singular('drone')) {
            $detail = \App\fds_get_drone_detail_data((int) get_the_ID());
            $media  = is_array($detail['hero_media'] ?? null) ? $detail['hero_media'] : [];

            return $this->preload(
                (string) ($media['url'] ?? ($detail['hero_url'] ?? '')),
                (string) ($media['srcset'] ?? ($detail['hero_srcset'] ?? '')),
                '100vw'
            );
        }

        $context = \App\fds_get_current_layanan_context();
        if (in_array(($context['kind'] ?? ''), ['sektor', 'kategori'], true)) {
            $data = is_array($context['data'] ?? null) ? $context['data'] : [];
            $slug = (string) ($data['slug'] ?? '');
            if ($context['kind'] === 'sektor') {
                $visuals = \App\fds_get_sector_visuals($slug, $data);

                return $this->preload((string) ($visuals['hero_img'] ?? ($data['image'] ?? '')));
            }
            $visuals = \App\fds_get_category_visuals($slug, $data);

            return $this->preload((string) ($visuals['hero_img'] ?? ''));
        }

        if (is_singular('post') && has_post_thumbnail()) {
            $thumb = (int) get_post_thumbnail_id();

            return $this->preload(
                (string) wp_get_attachment_image_url($thumb, 'large'),
                (string) wp_get_attachment_image_srcset($thumb, 'large'),
                (string) wp_get_attachment_image_sizes($thumb, 'large')
            );
        }

        return null;
    }

    private function preload(string $href, string $srcset = '', string $sizes = ''): ?array
    {
        return $href === '' ? null : ['href' => $href, 'srcset' => $srcset, 'sizes' => $sizes];
    }
}
