<?php

/**
 * Global Theme Helper Functions (Non-namespaced)
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('fds_img')) {
    function fds_img($key, $default = '') {
        if (function_exists('App\fds_img')) {
            return \App\fds_img($key, $default);
        }
        $val = get_option("fds_img_{$key}", '');
        return !empty($val) ? $val : $default;
    }
}

if (!function_exists('fds_optimized_img_url')) {
    /**
     * Cerdas mengonversi URL foto mentah berukuran besar (kamera/AI) menjadi ukuran web teroptimasi (large/medium_large)
     * jika tersedia di WordPress Media Library, memangkas payload hingga 85-95%.
     */
    function fds_optimized_img_url($url, $size = 'large') {
        if (empty($url) || !is_string($url)) {
            return $url;
        }

        // Hanya proses media lokal uploads WordPress
        if (strpos($url, '/wp-content/uploads/') === false) {
            return $url;
        }

        static $cache = [];
        $cache_key = md5($url . '_' . $size);
        if (isset($cache[$cache_key])) {
            return $cache[$cache_key];
        }

        // Cek jika URL sudah merupakan versi resized (-1024x..., -768x..., dsb)
        if (preg_match('/-\d+x\d+\.(jpe?g|png|webp|avif)$/i', $url)) {
            $cache[$cache_key] = $url;
            return $url;
        }

        // Resolusi attachment ID
        $attachment_id = attachment_url_to_postid($url);
        if ($attachment_id) {
            $src = wp_get_attachment_image_url($attachment_id, $size);
            if ($src) {
                $cache[$cache_key] = $src;
                return $src;
            }
        }

        $cache[$cache_key] = $url;
        return $url;
    }
}

if (!function_exists('fds_img_dimensions')) {
    /**
     * Ukuran asli (lebar, tinggi) gambar Media Library dari URL-nya, untuk atribut width/height
     * agar browser menyiapkan ruang sebelum gambar termuat (mencegah CLS).
     * Mengembalikan [] untuk gambar luar/SVG/tanpa metadata.
     */
    function fds_img_dimensions($url): array {
        if (empty($url) || !is_string($url) || strpos($url, '/wp-content/uploads/') === false) {
            return [];
        }

        static $cache = [];
        if (isset($cache[$url])) {
            return $cache[$url];
        }

        $dims = [];
        // URL ukuran turunan (-768x512.webp) sudah memuat dimensinya
        if (preg_match('/-(\d+)x(\d+)\.(jpe?g|png|webp|avif|gif)$/i', $url, $m)) {
            $dims = [(int) $m[1], (int) $m[2]];
        } else {
            $attachment_id = attachment_url_to_postid($url);
            $meta = $attachment_id ? wp_get_attachment_metadata($attachment_id) : [];
            if (!empty($meta['width']) && !empty($meta['height'])) {
                $dims = [(int) $meta['width'], (int) $meta['height']];
            }
        }

        $cache[$url] = $dims;
        return $dims;
    }
}

if (!function_exists('fds_posts_pagination')) {
    /**
     * Render modern numbered circular pagination for WordPress queries
     */
    function fds_posts_pagination($query = null) {
        global $wp_query;
        $q = $query ?: $wp_query;
        $total_pages = (int) $q->max_num_pages;
        $current_page = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));

        if ($total_pages <= 1) {
            return '';
        }

        $html = '<nav aria-label="Navigasi Halaman" class="flex items-center justify-center gap-2 sm:gap-2.5 flex-wrap my-2">';

        // Prev Button
        if ($current_page > 1) {
            $prev_url = esc_url(get_pagenum_link($current_page - 1));
            $html .= '<a href="' . $prev_url . '" aria-label="Halaman Sebelumnya" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white hover:bg-[#f5f5f7] hover:border-[#0f808a]/40 text-[#1d1d1f] hover:text-[#0f808a] border border-black/[0.08] shadow-sm flex items-center justify-center transition-all duration-150 active:scale-95">
                <svg class="w-4 h-4 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>';
        } else {
            $html .= '<span aria-disabled="true" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white text-[#94a3b8] border border-black/[0.06] shadow-sm flex items-center justify-center opacity-40 cursor-not-allowed select-none">
                <svg class="w-4 h-4 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </span>';
        }

        // Page Numbers
        $range = 2;
        for ($i = 1; $i <= $total_pages; $i++) {
            if ($i == 1 || $i == $total_pages || ($i >= $current_page - $range && $i <= $current_page + $range)) {
                if ($i == $current_page) {
                    $html .= '<span aria-current="page" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-[#0f808a] text-white font-semibold text-[13.5px] flex items-center justify-center shadow-md select-none">' . $i . '</span>';
                } else {
                    $page_url = esc_url(get_pagenum_link($i));
                    $html .= '<a href="' . $page_url . '" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white hover:bg-[#f5f5f7] hover:border-[#0f808a]/40 text-[#1d1d1f] hover:text-[#0f808a] font-medium text-[13.5px] border border-black/[0.08] shadow-sm flex items-center justify-center transition-all duration-150 active:scale-95">' . $i . '</a>';
                }
            } elseif ($i == 2 && $current_page - $range > 2) {
                $html .= '<span class="w-6 sm:w-8 h-10 text-[#86868b] font-medium text-[14px] flex items-center justify-center select-none">&hellip;</span>';
            } elseif ($i == $total_pages - 1 && $current_page + $range < $total_pages - 1) {
                $html .= '<span class="w-6 sm:w-8 h-10 text-[#86868b] font-medium text-[14px] flex items-center justify-center select-none">&hellip;</span>';
            }
        }

        // Next Button
        if ($current_page < $total_pages) {
            $next_url = esc_url(get_pagenum_link($current_page + 1));
            $html .= '<a href="' . $next_url . '" aria-label="Halaman Berikutnya" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white hover:bg-[#f5f5f7] hover:border-[#0f808a]/40 text-[#1d1d1f] hover:text-[#0f808a] border border-black/[0.08] shadow-sm flex items-center justify-center transition-all duration-150 active:scale-95">
                <svg class="w-4 h-4 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>';
        } else {
            $html .= '<span aria-disabled="true" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white text-[#94a3b8] border border-black/[0.06] shadow-sm flex items-center justify-center opacity-40 cursor-not-allowed select-none">
                <svg class="w-4 h-4 text-current" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </span>';
        }

        $html .= '</nav>';
        return $html;
    }
}

if (!function_exists('fds_clean_string')) {
    /**
     * Clean and safely decode HTML entities from dynamic strings
     */
    function fds_clean_string($val) {
        if (!is_string($val)) return $val;
        $prev = '';
        while ($prev !== $val) {
            $prev = $val;
            $val = wp_specialchars_decode($val, ENT_QUOTES);
            $val = html_entity_decode($val, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        return $val;
    }
}

if (!function_exists('fds_scrub_legacy_text')) {
    /**
     * Sanitasi defensif output SSR dari klaim lama yang tidak terverifikasi.
     */
    function fds_scrub_legacy_text($text, bool $allowTkdn = true, bool $allowSni = true, bool $allowIso = true) {
        if (!is_string($text) || $text === '') {
            return $text;
        }

        $text = str_ireplace('FDS STATION', 'FDS Station', $text);
        $text = preg_replace('/\bBest\s+UAV\b/i', 'UAV Industri', $text);
        $text = preg_replace('/\bsejak\s*(?:tahun\s*)?2012\b/i', 'dengan rekayasa lokal Indonesia', $text);
        $text = preg_replace('/\b(?:kamera\s+termal\s+(?:inframerah\s+)?FLIR|FLIR)\b/i', 'kamera termal inframerah', $text);
        $text = preg_replace('/\s*[|·,;\/-]?\s*\b(?:Tahan\s+(?:Air|Debu)(?:\s*(?:&|dan)\s*Debu)?\s*)?IP\s?(?:54|67|68)\b(?:\s*(?:&|\/|,|-|dan|serta)?\s*(?:debu|air|dust|waterproof|hujan|cipratan|tahan\s+\w+))*/i', ' ', $text);
        $text = preg_replace('/\s*\(\s*Tanpa\s+klaim[^)]*\)/i', '', $text);
        $text = preg_replace('/\bTanpa\s+klaim\s+TKDN(?:\s*\/\s*SNI)?\b/i', '', $text);
        $text = str_ireplace(['/#produk', '/#kontak'], ['/produk/', '/kontak/#hubungi-form'], $text);

        if (!$allowSni) {
            $text = preg_replace('/\s*[|·,;\/&]?\s*\bSNI\s*9199:2023\b\s*/i', ' ', $text);
        }
        if (!$allowTkdn) {
            $text = preg_replace('/\s*[|·,;\/&]?\s*\b(?:sertifikat\s+|bersertifikat\s+)?TKDN(?:\s*\+\s*BMP)?(?:\s*(?:hingga|sebesar)?\s*6[02][,.]\d+%)?(?=\s|$|[|·,;\/).])\s*/i', ' ', $text);
        }
        if (!$allowIso) {
            $text = preg_replace('/\s*[|·,;\/&]?\s*\bISO\s*9001(?::\d+)?\b\s*/i', ' ', (string) $text);
        }

        // Clean dangling standard prepositions & punctuation left by removed claims
        $text = preg_replace('/\b(?:berstandar|bersertifikat|standar|sertifikasi)\s+(?:(?:dan|serta|&)\s+)+/i', 'berstandar ', (string) $text);
        $text = preg_replace('/\b(?:dengan|yang|telah)\s+(?:berstandar|bersertifikat)\s*(?=[,.;:|]|$)/i', '', (string) $text);
        $text = preg_replace('/\b(?:berstandar|bersertifikat|standar|sertifikasi)\s*(?=[,.;:|]|$)/i', '', (string) $text);
        $text = preg_replace('/\s*([,;:.!?])(?=\s|$|[),.;:])/u', '$1', (string) $text);
        $text = preg_replace('/,\s*,+/u', ',', (string) $text);
        $text = preg_replace('/\s*([|·])\s*(?:[|·]\s*)+/u', ' $1 ', (string) $text);
        $text = preg_replace('/([a-zA-Z0-9])([|·])(?=\s)/u', '$1 $2', (string) $text);
        $text = preg_replace('/^[|\s·\/,;]+|[|\s·\/,;]+$/u', '', (string) $text);
        $text = preg_replace('/\s{2,}/', ' ', (string) $text);

        return trim((string) $text);
    }
}

if (!function_exists('fds_sort_drone_posts')) {
    /**
     * Mengurutkan post CPT drone: unit dengan menu_order > 0 lebih dulu (ascending),
     * sisanya mengikuti urutan logis FDS (FERTO 5 -> 50 -> DELTAV -> MULTIPURPOSE -> DELFRO).
     */
    function fds_sort_drone_posts(array $posts): array {
        $priority = [
            'ferto-5l'     => 10,
            'ferto-5'      => 10,
            'ferto-10l'    => 20,
            'ferto-10'     => 20,
            'ferto-15l'    => 30,
            'ferto-15'     => 30,
            'ferto-22l'    => 40,
            'ferto-22'     => 40,
            'ferto-30l'    => 50,
            'ferto-30'     => 50,
            'ferto-50l'    => 60,
            'ferto-50'     => 60,
            'deltav'       => 70,
            'multipurpose' => 80,
            'delfro'       => 90,
        ];

        usort($posts, function ($a, $b) use ($priority) {
            $ma = (is_object($a) && isset($a->menu_order)) ? (int) $a->menu_order : 0;
            $mb = (is_object($b) && isset($b->menu_order)) ? (int) $b->menu_order : 0;
            if ($ma > 0 && $mb > 0 && $ma !== $mb) {
                return $ma <=> $mb;
            }
            if ($ma > 0 && $mb <= 0) {
                return -1;
            }
            if ($mb > 0 && $ma <= 0) {
                return 1;
            }

            $sa = is_object($a) ? strtolower((string) ($a->post_name ?? '')) : '';
            $sb = is_object($b) ? strtolower((string) ($b->post_name ?? '')) : '';
            $wa = $priority[$sa] ?? 500;
            $wb = $priority[$sb] ?? 500;
            if ($wa === $wb) {
                if ($wa === 500 && preg_match('/\d+/', $sa, $na) && preg_match('/\d+/', $sb, $nb)) {
                    $pa = preg_replace('/\d+.*$/', '', $sa);
                    $pb = preg_replace('/\d+.*$/', '', $sb);
                    if ($pa === $pb && ((int) $na[0]) !== ((int) $nb[0])) {
                        return ((int) $na[0]) <=> ((int) $nb[0]);
                    }
                }
                return strcmp($sa, $sb);
            }
            return $wa <=> $wb;
        });

        return array_values($posts);
    }
}

if (!function_exists('fds_get_published_drones')) {
    /**
     * Semua drone berstatus publish, sudah diurutkan dengan fds_sort_drone_posts().
     * Dihitung sekali per request lalu dipakai ulang oleh mega menu, beranda, bandingkan,
     * kontak, schema katalog, dan /llms.txt. Memo ikut reset saat drone disimpan
     * (fds_drone_cache_gen naik di hook save_post_drone).
     *
     * @return \WP_Post[]
     */
    function fds_get_published_drones(): array {
        static $memo = null;

        $gen = (int) ($GLOBALS['fds_drone_cache_gen'] ?? 0);
        if ($memo === null || $memo['gen'] !== $gen) {
            $posts = get_posts([
                'post_type'      => 'drone',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'orderby'        => 'menu_order ID',
                'order'          => 'ASC',
            ]);
            $memo = ['gen' => $gen, 'posts' => fds_sort_drone_posts($posts)];
        }

        return $memo['posts'];
    }
}

if (!function_exists('fds_resolve_mitra_alt')) {
    /**
     * Resolusi nama institusi resmi untuk alt text logo mitra berdasarkan identifikasi visual file logo.
     */
    function fds_resolve_mitra_alt(int $post_id, string $logo_url = ''): string {
        $filename = strtolower(basename((string) parse_url($logo_url, PHP_URL_PATH)));
        $verified_map = [
            '/(?:^|[^a-z])pln(?:[^a-z]|$)/i'             => 'PLN (PT PLN Persero)',
            '/one-stope|rpx/i'                             => 'RPX One Stop Logistics',
            '/(?:^|[^a-z])ugm(?:[^a-z]|$)/i'             => 'Universitas Gadjah Mada (UGM)',
            '/(?:^|[^a-z])itb(?:[^a-z]|$)/i'             => 'Institut Teknologi Bandung (ITB)',
            '/(?:^|[^a-z])pama(?:[^a-z]|$)/i'            => 'PAMA (PT Pamapersada Nusantara)',
            '/logo-2(?:-\d+)?\./i'                         => 'Pupuk Indonesia Holding Company',
            '/easy-green/i'                                => 'Easy Green',
            '/298568562_106915562125042|sawit-sumbermas/i' => 'Sawit Sumbermas Sarana (SSMS)',
            '/petrokimia[_-]?gresik/i'                     => 'PT Petrokimia Gresik',
            '/petrokimia[_-]?kayu/i'                       => 'Petrokimia Kayaku',
            '/mhucoal?/i'                                  => 'MHU Coal (Multi Harapan Utama)',
            '/instiper/i'                                  => 'Institut Pertanian STIPER (INSTIPER) Yogyakarta',
            '/maxresdefault|benih/i'                       => 'Benih Bhineka Nusantara',
            '/petrosida/i'                                 => 'PT Petrosida Gresik',
            '/djarum/i'                                    => 'Djarum',
            '/bumitama/i'                                  => 'Bumitama Gunajaya Agro',
            '/javlec/i'                                    => 'JAVLEC',
            '/(?:^|[^a-z])batan(?:[^a-z]|$)/i'           => 'BATAN (Badan Tenaga Nuklir Nasional)',
            '/akebono/i'                                   => 'PT Akebono Brake Astra Indonesia',
        ];

        foreach ($verified_map as $pattern => $institution) {
            if ($filename !== '' && preg_match($pattern, $filename)) {
                return $institution;
            }
        }

        $thumb_id = $post_id > 0 ? (int) get_post_thumbnail_id($post_id) : 0;
        $att_alt  = $thumb_id > 0 ? trim((string) fds_clean_string((string) get_post_meta($thumb_id, '_wp_attachment_image_alt', true))) : '';
        if ($att_alt !== '' && !preg_match('/^(?:img|dsc|whatsapp|snapinsta|maxresdefault|\d{5,})/i', $att_alt)) {
            return $att_alt;
        }

        $post_title = $post_id > 0 ? trim((string) fds_clean_string((string) get_the_title($post_id))) : '';
        if ($post_title !== '' && !preg_match('/^(?:img|dsc|whatsapp|snapinsta|maxresdefault|\d{5,})/i', $post_title)) {
            return $post_title;
        }

        return 'Mitra Institusi Full Drone Solutions';
    }
}

if (!function_exists('fds_deep_decode')) {
    /**
     * Recursively clean and decode HTML entities from arrays or strings
     */
    function fds_deep_decode($val) {
        if (is_array($val)) {
            return array_map('fds_deep_decode', $val);
        }
        return fds_clean_string($val);
    }
}

if (!function_exists('fds_get_default_drone_catalog')) {
    /**
     * Global accessor for default drone catalog specs
     */
    function fds_get_default_drone_catalog() {
        if (function_exists('\App\fds_get_default_drone_catalog')) {
            return \App\fds_get_default_drone_catalog();
        }
        return [];
    }
}

if (!function_exists('fds_aos')) {
    /**
     * Generate HTML attributes for AOS animation
     *
     * @param string $type fade-up, fade-down, fade-left, fade-right, zoom-in, etc.
     * @param int $delay delay in milliseconds
     * @param int|null $offset trigger offset in pixels
     * @param int|null $duration animation duration in milliseconds
     * @return string
     */
    function fds_aos($type = 'fade-up', $delay = 0, $offset = null, $duration = null) {
        $attrs = 'data-aos="' . esc_attr($type) . '"';
        if ($delay > 0) {
            $attrs .= ' data-aos-delay="' . intval($delay) . '"';
        }
        if ($offset !== null) {
            $attrs .= ' data-aos-offset="' . intval($offset) . '"';
        }
        if ($duration !== null) {
            $attrs .= ' data-aos-duration="' . intval($duration) . '"';
        }
        return $attrs;
    }
}

if (!function_exists('fds_stagger')) {
    /**
     * Generate staggered AOS attributes for looped items
     *
     * @param int $index current loop index (0-based)
     * @param int $step step interval in milliseconds (default 100)
     * @param int $base base delay in milliseconds (default 0)
     * @param string $type animation type (default fade-up)
     * @param int $modulo optional modulo for row-based staggering (e.g. 3 for 3 columns)
     * @return string
     */
    function fds_stagger($index = 0, $step = 100, $base = 0, $type = 'fade-up', $modulo = 0) {
        $idx = intval($index);
        $st = intval($step);
        $bs = intval($base);
        $mod = intval($modulo);

        $delay = ($mod > 0) ? (($idx % $mod) * $st + $bs) : ($idx * $st + $bs);
        return fds_aos($type, $delay);
    }
}


