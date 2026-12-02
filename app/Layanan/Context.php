<?php

namespace App\Layanan;

/**
 * Konteks Layanan halaman aktif: Hub, salah satu Sektor Industri, salah satu Kategori Layanan, atau null.
 *
 * Dipakai navbar (menu aktif), preload LCP, SEO, dan template layanan. Hasilnya dimemo per
 * halaman aktif karena tiap resolusi menjalankan ~9x is_page('layanan/...') berbasis path.
 */
class Context
{
    /** @var array<string, array|null> */
    private static array $memo = [];

    /**
     * @return array{kind: string, slug: string, data: array}|null
     */
    public static function current(): ?array
    {
        if (!did_action('wp')) {
            return self::resolve();
        }

        $key = (int) get_queried_object_id() . '|' . (is_page() ? 'p' : 'x');
        if (!array_key_exists($key, self::$memo)) {
            self::$memo[$key] = self::resolve();
        }

        return self::$memo[$key];
    }

    /**
     * Halaman aktif adalah anak langsung dari halaman /layanan/.
     */
    public static function isChildOfLayanan(): bool
    {
        $qid = get_queried_object_id();
        if (!$qid) {
            return false;
        }
        $parentId = (int) wp_get_post_parent_id($qid);
        if ($parentId <= 0) {
            return false;
        }

        return get_post_field('post_name', $parentId) === 'layanan';
    }

    private static function resolve(): ?array
    {
        $sectors    = \App\fds_get_layanan_sectors();
        $categories = \App\fds_get_layanan_categories();

        if (is_page('layanan')) {
            return ['kind' => 'hub', 'slug' => 'layanan', 'data' => \App\fds_get_layanan_hub_data()];
        }

        foreach (['sektor' => $sectors, 'kategori' => $categories] as $kind => $items) {
            foreach ($items as $slug => $data) {
                if (is_page('layanan/' . $slug) || (is_page($slug) && self::isChildOfLayanan())) {
                    return ['kind' => $kind, 'slug' => $slug, 'data' => $data];
                }
            }
        }

        // Fallback berbasis template file jika slug halaman disesuaikan di WP Admin.
        $template = get_page_template_slug(get_queried_object_id());
        $postSlug = get_post_field('post_name', get_queried_object_id());
        if ($template === 'template-layanan-hub.blade.php') {
            return ['kind' => 'hub', 'slug' => 'layanan', 'data' => \App\fds_get_layanan_hub_data()];
        }
        if ($template === 'template-layanan-sektor.blade.php' && isset($sectors[$postSlug])) {
            return ['kind' => 'sektor', 'slug' => $postSlug, 'data' => $sectors[$postSlug]];
        }
        if ($template === 'template-layanan-kategori.blade.php' && isset($categories[$postSlug])) {
            return ['kind' => 'kategori', 'slug' => $postSlug, 'data' => $categories[$postSlug]];
        }

        return null;
    }
}
