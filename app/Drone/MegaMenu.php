<?php

namespace App\Drone;

/**
 * Data menu Produk (mega menu desktop, menu seluler, kolom produk footer).
 *
 * Dibangun dari taksonomi `kategori_drone` + CPT `drone`, di-cache di transient
 * `fds_mega_menu_data_v5` (12 jam) dan dimemo per request. Grup memakai term_id,
 * bukan slug, agar drone tetap tampil saat nama/slug kategori diganti.
 */
class MegaMenu
{
    private const TRANSIENT = 'fds_mega_menu_data_v5';

    /** @var array{menu_groups: array, footer_drones: array}|null */
    private static ?array $memo = null;

    /**
     * @return array{menu_groups: array, footer_drones: array}
     */
    public static function data(): array
    {
        if (self::$memo !== null) {
            return self::$memo;
        }

        $menuGroups = self::orderedGroups(self::categoryData());

        // Daftar datar untuk footer tanpa query tambahan saat cache hit.
        $footerDrones = [];
        foreach ($menuGroups as $group) {
            foreach ($group['drones'] as $drone) {
                $footerDrones[$drone['id']] = $drone;
            }
        }
        ksort($footerDrones);

        return self::$memo = ['menu_groups' => $menuGroups, 'footer_drones' => $footerDrones];
    }

    /**
     * Teks bersih untuk menu: hanya string/angka, entity HTML di-decode.
     */
    public static function clean($value): string
    {
        if (!is_string($value) && !is_numeric($value)) {
            return '';
        }

        return (string) fds_clean_string((string) $value);
    }

    /**
     * Data kategori → drone dari transient, atau dibangun ulang bila kosong/basi.
     */
    private static function categoryData(): array
    {
        $data = get_transient(self::TRANSIENT);

        if ($data !== false && (strpos(serialize($data), '/kategori-drone/') !== false || strpos(serialize($data), '#produk') !== false)) {
            $data = false;
        }
        if (is_array($data)) {
            return fds_deep_decode($data);
        }

        $terms = self::terms();
        $data  = [];
        foreach ($terms as $term) {
            $gid        = (int) ($term->term_id ?? 0);
            $data[$gid] = self::group($gid, (string) $term->name, (string) $term->slug, (string) ($term->description ?? ''));
        }

        foreach (fds_get_published_drones() as $post) {
            self::addDrone($data, $post, $terms);
        }

        $data = fds_deep_decode($data);
        set_transient(self::TRANSIENT, $data, 12 * HOUR_IN_SECONDS);

        return $data;
    }

    private static function terms(): array
    {
        $terms = get_terms([
            'taxonomy'   => 'kategori_drone',
            'hide_empty' => true,
            'orderby'    => 'term_id',
            'order'      => 'ASC',
        ]);

        if (empty($terms) || is_wp_error($terms)) {
            return [
                (object) ['term_id' => -1, 'name' => 'Agrikultur', 'slug' => 'agrikultur', 'description' => 'Pertanian Presisi FERTO 5L – 50L'],
                (object) ['term_id' => -2, 'name' => 'Pemetaan & GIS', 'slug' => 'pemetaan-gis', 'description' => 'Survei Geospasial & Inspeksi Aset'],
                (object) ['term_id' => -3, 'name' => 'Kargo', 'slug' => 'kargo', 'description' => 'Distribusi Logistik Cepat 10 kg'],
            ];
        }

        return array_values(array_filter($terms, static fn ($t) => stripos((string) $t->slug, 'rebo') === false));
    }

    private static function group($termId, string $name, string $slug, string $description): array
    {
        $cleanSlug = sanitize_title($slug);

        return [
            'term_id'     => $termId,
            'name'        => self::clean($name),
            'slug'        => $slug,
            'description' => self::clean($description),
            'term_url'    => home_url('/produk/#kategori-' . ($cleanSlug !== '' ? $cleanSlug : 'lainnya')),
            'drones'      => [],
            'is_ferto'    => false,
        ];
    }

    private static function addDrone(array &$data, \WP_Post $post, array $terms): void
    {
        $slug = strtolower((string) $post->post_name);
        if (strpos($slug, 'rebo') !== false || strpos($slug, 'agrea') !== false || strpos($slug, 'ferto-20') !== false) {
            return;
        }

        $isFerto = strpos($slug, 'ferto') === 0;
        $isSni   = in_array($slug, ['ferto-15', 'ferto-15l', 'ferto-22', 'ferto-22l'], true);

        $postTerms = get_the_terms($post->ID, 'kategori_drone');
        $hasTerms  = !empty($postTerms) && !is_wp_error($postTerms);
        $metaCat   = null;
        $metaSlug  = null;
        $gid       = 0;
        if ($hasTerms) {
            $gid = (int) $postTerms[0]->term_id;
        } else {
            // Drone tanpa term: cocokkan meta kategori ke term yang ada (slug/name), bukan slug hardcode.
            $metaCat  = self::clean((string) (get_post_meta($post->ID, 'drone_kategori', true) ?: 'Agrikultur'));
            $metaSlug = sanitize_title($metaCat);
            foreach ($terms as $term) {
                if (strtolower((string) $term->slug) === $metaSlug || strcasecmp((string) $term->name, $metaCat) === 0) {
                    $gid = (int) $term->term_id;
                    break;
                }
            }
            if (!$gid) {
                $gid = 'meta_' . $metaSlug;
            }
        }
        if (stripos((string) $gid, 'rebo') !== false) {
            return;
        }

        if (!isset($data[$gid])) {
            $name       = $hasTerms ? $postTerms[0]->name : ($metaCat ?? 'Agrikultur');
            $data[$gid] = self::group(is_int($gid) ? $gid : 0, (string) $name, (string) ($metaSlug ?? ''), '');
        }

        $badge = self::clean((string) (get_post_meta($post->ID, 'drone_badge', true) ?: 'Unggulan'));
        $desc  = self::clean((string) (get_post_meta($post->ID, 'drone_tagline', true) ?: wp_trim_words((string) (get_post_meta($post->ID, 'drone_desc', true) ?: $post->post_content), 12)));
        $spec  = self::clean(self::specPreview($post->ID) ?: 'Spesifikasi Lengkap');
        $badge = fds_scrub_legacy_text($badge, $isFerto, $isSni);
        $desc  = fds_scrub_legacy_text($desc, $isFerto, $isSni);
        $spec  = fds_scrub_legacy_text($spec, $isFerto, $isSni);
        if ($slug === 'ferto-15' || $slug === 'ferto-15l') {
            $spec = preg_replace('/\b15\s*(?:L|Liter)\b/i', '17 Liter', $spec);
        }

        $data[$gid]['drones'][] = [
            'id'    => $post->ID,
            'url'   => get_permalink($post->ID),
            'name'  => self::clean((string) $post->post_title),
            'slug'  => $post->post_name,
            'badge' => $badge,
            'desc'  => $desc,
            'spec'  => $spec,
        ];
        if ($isFerto) {
            $data[$gid]['is_ferto'] = true;
        }
    }

    /**
     * Dua baris pertama spesifikasi mentah ("Label: Nilai") → "Nilai · Nilai".
     */
    private static function specPreview(int $postId): string
    {
        $raw = self::clean((string) get_post_meta($postId, 'drone_specs_raw', true));
        if ($raw === '') {
            return '';
        }

        $parts = [];
        foreach (array_slice(array_filter(array_map('trim', explode("\n", $raw))), 0, 2) as $line) {
            $pair = explode(':', $line, 2);
            if (count($pair) === 2) {
                $parts[] = preg_replace('/^(Kapasitas\s+Tangki|Kapasitas\s+Payload\s+Biji|Kapasitas\s+Payload|Payload\s+Kapasitas|Payload):\s*/i', '', trim($pair[1]));
            }
        }

        return implode(' · ', $parts);
    }

    /**
     * Urutan kanonik grup (Urutan Kategori Drone → kategori utama Logo & Navbar → terbanyak drone),
     * lalu potong sesuai batas tampil per grup.
     */
    private static function orderedGroups(array $data): array
    {
        $limits     = \App\fds_get_menu_prod_limits();
        $withDrones = array_values(array_filter($data, static fn ($g) => !empty($g['drones'])));
        $groups     = \App\fds_sort_drone_category_groups($withDrones);

        foreach ($groups as $i => $group) {
            $limit                   = ($i === 0) ? (int) $limits['primary'] : (int) $limits['other'];
            $groups[$i]['limit']     = $limit;
            $groups[$i]['shown']     = array_slice($group['drones'], 0, $limit);
            $groups[$i]['remaining'] = max(0, count($group['drones']) - $limit);
        }

        return $groups;
    }
}
