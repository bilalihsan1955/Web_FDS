<?php

namespace App\Drone;

/**
 * Daftar produk drone di section #produk beranda (tab kategori + baris produk).
 *
 * Kategori diambil dari taksonomi `kategori_drone` (urutan admin, tanpa yang disembunyikan
 * dari beranda), produk dari fds_get_published_drones() + data detail canonical.
 */
class HomepageLineup
{
    private const SNI_SLUGS   = ['ferto-15l', 'ferto-22l', 'ferto-15', 'ferto-22'];
    private const FERTO_15    = ['ferto-15l', 'ferto-15'];
    private const DUMMY_VALUE = '/^(?:Contoh\s*Dummy|Produk\s*Mitra)$/i';

    /**
     * @return array{categories: string[], products: array<int, array>}
     */
    public static function build(string $filterAll): array
    {
        $products = [];
        foreach (fds_get_published_drones() as $post) {
            $product = self::product($post);
            if ($product !== null) {
                $products[] = $product;
            }
        }

        $categories = [$filterAll];
        foreach (array_merge(self::termNames(), array_column($products, 'cat')) as $name) {
            if ($name !== '' && !in_array($name, $categories, true)) {
                $categories[] = $name;
            }
        }

        return ['categories' => $categories, 'products' => $products];
    }

    private static function clean($text): string
    {
        return fds_clean_string((string) $text);
    }

    private static function scrub($text, bool $tkdn = true, bool $sni = true, bool $iso = true): string
    {
        return fds_scrub_legacy_text(self::clean($text), $tkdn, $sni, $iso);
    }

    /**
     * Nama kategori untuk tab filter (urutan admin, tanpa "reboisasi" & yang disembunyikan dari beranda).
     * Bila taksonomi kosong, pakai tiga kategori bawaan.
     */
    private static function termNames(): array
    {
        $terms = get_terms([
            'taxonomy'   => 'kategori_drone',
            'hide_empty' => true,
            'orderby'    => 'term_id',
            'order'      => 'ASC',
        ]);
        if (empty($terms) || is_wp_error($terms)) {
            return ['Agrikultur', 'Pemetaan & GIS', 'Kargo'];
        }

        $names = [];
        foreach (\App\fds_sort_kategori_terms($terms) as $term) {
            if (strtolower((string) $term->slug) === 'reboisasi') {
                continue;
            }
            if (!empty(\App\fds_get_kategori_product_rules((int) $term->term_id)['hide_home'])) {
                continue;
            }
            $names[] = self::clean($term->name);
        }

        return $names;
    }

    private static function product(\WP_Post $post): ?array
    {
        $slug = strtolower((string) $post->post_name);
        if (strpos($slug, 'rebo') !== false || strpos($slug, 'agrea') !== false || strpos($slug, 'ferto-20') !== false) {
            return null;
        }

        $profile = \App\fds_get_drone_product_profile((int) $post->ID);
        if (!empty($profile['hide_home'])) {
            return null;
        }

        $terms    = get_the_terms($post->ID, 'kategori_drone');
        $category = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : (get_post_meta($post->ID, 'drone_kategori', true) ?: 'Agrikultur');
        if (stripos((string) $category, 'rebo') !== false) {
            return null;
        }

        $detail    = \App\fds_get_drone_detail_data((int) $post->ID);
        $isPayload = !empty($detail['is_payload']) || !empty($profile['is_payload']);
        $isFerto   = !$isPayload && strpos($slug, 'ferto') === 0;
        $hasSni    = !$isPayload && in_array($slug, self::SNI_SLUGS, true);

        $badge   = $detail['badge'] ?? (get_post_meta($post->ID, 'drone_badge', true) ?: 'Unggulan');
        $tagline = $detail['tagline'] ?? get_post_meta($post->ID, 'drone_tagline', true);
        $desc    = $detail['desc'] ?? (get_post_meta($post->ID, 'drone_desc', true) ?: $post->post_content);

        $name      = self::scrub($detail['name'] ?? get_the_title($post->ID), $isFerto, $hasSni);
        $badge     = self::scrub($badge, $isFerto, $hasSni);
        $descPlain = self::scrub(wp_strip_all_tags((string) ($tagline ?: wp_trim_words((string) $desc, 18))), $isFerto, $hasSni);
        $summary   = self::specSummary($post, $detail, $slug, $isPayload, $isFerto, $hasSni);

        return [
            'id'         => $post->ID,
            'url'        => get_permalink($post->ID),
            'slug'       => $post->post_name,
            'name'       => $name,
            'cat'        => self::clean($category),
            'is_payload' => $isPayload,
            'badge'      => $badge !== '' ? $badge : 'Unggulan',
            'desc'       => $descPlain,
            'specs'      => $summary !== '' ? $summary : self::specFallback($isPayload, $isFerto, $hasSni),
            'thumb'      => !empty($detail['hero_url']) ? $detail['hero_url'] : get_the_post_thumbnail_url($post->ID, 'thumbnail'),
        ];
    }

    /**
     * 2–3 nilai spesifikasi pertama untuk pratinjau baris (aman dari klaim terlarang).
     */
    private static function specSummary(\WP_Post $post, array $detail, string $slug, bool $isPayload, bool $isFerto, bool $hasSni): string
    {
        $parts = [];

        if (!empty($detail['specs']) && is_array($detail['specs'])) {
            foreach ($detail['specs'] as $row) {
                if (!is_array($row) || count($row) < 2) {
                    continue;
                }
                $label = self::scrub(trim((string) $row[0]), $isFerto, $hasSni);
                $value = self::scrub(trim((string) $row[1]), $isFerto, $hasSni, stripos($label, 'sertifikasi') === false);
                if ($value !== '' && !preg_match(self::DUMMY_VALUE, $value)) {
                    $parts[] = $value;
                }
                if (count($parts) >= 3) {
                    break;
                }
            }

            return implode(' · ', $parts);
        }

        $raw = $isPayload
            ? (get_post_meta($post->ID, 'drone_payload_specs_raw', true) ?: get_post_meta($post->ID, 'drone_specs_raw', true))
            : get_post_meta($post->ID, 'drone_specs_raw', true);
        if (!$raw) {
            return '';
        }

        foreach (array_filter(array_map('trim', explode("\n", (string) $raw))) as $line) {
            $pair = explode(':', $line, 2);
            if (count($pair) === 2) {
                $label = self::scrub(trim($pair[0]), $isFerto, $hasSni);
                $value = self::scrub(trim($pair[1]), $isFerto, $hasSni, stripos($label, 'sertifikasi') === false);
                if (in_array($slug, self::FERTO_15, true)
                    && (stripos($label, 'kapasitas') !== false || stripos($label, 'payload') !== false || stripos($label, 'tangki') !== false)
                    && stripos($value, '17') === false) {
                    $value = '17 Liter';
                }
                if ($value !== '') {
                    $parts[] = $value;
                }
            }
            if (count($parts) >= 3) {
                break;
            }
        }

        return implode(' · ', $parts);
    }

    private static function specFallback(bool $isPayload, bool $isFerto, bool $hasSni): string
    {
        if ($hasSni) {
            return 'TKDN 60,74% · SNI 9199:2023 · FDS Station';
        }
        if ($isFerto) {
            return 'TKDN 60,74% · FDS Station';
        }

        return $isPayload ? 'Produk Pabrikan Mitra · Integrasi UAV FDS' : 'FDS Station GCS · Manufaktur Lokal';
    }
}
