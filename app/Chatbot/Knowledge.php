<?php

namespace App\Chatbot;

/**
 * Basis pengetahuan chatbot: isi /llms.txt, dipangkas ke bagian yang relevan dengan pertanyaan.
 *
 * Model di CPU memproses ulang seluruh prompt di setiap pertanyaan, jadi mengirim hanya bagian
 * yang relevan mempercepat jawaban dan membuatnya lebih fokus. Bagian "Fakta Entitas"
 * (sertifikasi, alamat, kontak) selalu ikut. Pertanyaan umum mendapat gambaran produk & layanan.
 */
class Knowledge
{
    /** Batas panjang pengetahuan per pertanyaan (karakter, ±1.500 token). */
    private const BUDGET = 5000;

    private const SKIP     = ['korpus teknis'];
    private const ALWAYS   = ['fakta entitas'];
    private const OVERVIEW = ['katalog armada', '4 pilar'];

    private const STOPWORDS = 'yang dan di ke dari untuk dengan pada dalam apa apakah ada adalah itu ini saya aku kami kita anda kamu '
        . 'bisa dapat mau ingin tolong mohon berapa bagaimana gimana kenapa mengapa kapan mana dimana siapa juga atau tidak nggak gak '
        . 'ga ya iya kak min admin pak bu dong sih nya lah kah tanya info informasi jelaskan sebutkan saja aja tentang punya memiliki '
        . 'tersedia jual dijual menjual drone uav fds full solutions solusi pt karya angkasa the an of is for what how to in on and or';

    /** Kata pemicu (nilai) → istilah yang dicari di pengetahuan (kunci). */
    private const TOPICS = [
        'ferto agrikultur pertanian perkebunan penyemprotan' => 'sawah padi tani petani pertanian agrikultur agri pupuk semprot menyemprot penyemprotan sprayer spreader sawit kebun perkebunan pestisida hama tanaman jagung tebu',
        'deltav pemetaan lidar fotogrametri ortofoto survey'  => 'peta pemetaan mapping map survei survey ortofoto orthophoto fotogrametri topografi kontur gis aerial foto',
        'lidar point cloud deltav multipurpose'               => 'lidar laser',
        'delfro kargo logistik'                               => 'kargo cargo logistik kirim pengiriman paket angkut barang delivery',
        'multipurpose inspeksi energi infrastruktur termal'   => 'inspeksi termal thermal transmisi sutet tower listrik pipa aset pln',
        'pertambangan tambang stockpile volume'               => 'tambang pertambangan batubara nikel mining stockpile galian',
        'kehutanan vegetasi karbon biomassa'                  => 'hutan kehutanan karbon biomassa vegetasi mangrove',
        'bencana banjir longsor'                              => 'bencana banjir longsor gempa darurat',
        'multispectral hyperspectral ndvi multispektral'      => 'multispektral multispectral ndvi hiperspektral hyperspectral spektral',
        'pelatihan bootcamp pilot casr dkppu'                 => 'pelatihan training latihan kursus belajar bootcamp pilot lisensi operator',
        'perencanaan tata ruang kawasan'                      => 'perencanaan tata ruang rtrw rdtr kawasan konstruksi',
        'katalog armada bandingkan'                           => 'produk katalog model unit armada tipe jenis seri bandingkan banding perbandingan beda perbedaan compare vs',
        'layanan jasa'                                        => 'layanan jasa servis service',
        'newsroom blog'                                       => 'berita artikel blog newsroom studi kasus',
        'tentang sejarah profil'                              => 'profil sejarah perusahaan berdiri',
    ];

    public static function source(): string
    {
        return (string) \App\fds_build_llms_txt_content(false);
    }

    /** Pengetahuan yang relevan untuk pertanyaan ini, dalam urutan dokumen asli. */
    public static function forQuery(string $query): string
    {
        $doc   = self::parse(self::source());
        $picks = self::candidates($doc['sections'], self::terms($query));
        if (!array_filter($picks, static fn(array $p): bool => $p[0] < PHP_INT_MAX)) {
            $picks = array_merge($picks, self::candidates($doc['sections'], [], self::OVERVIEW));
        }
        usort($picks, static fn(array $a, array $b): int => [$b[0], $a[1], $a[2]] <=> [$a[0], $b[1], $b[2]]);

        $used   = mb_strlen($doc['preamble']);
        $chosen = [];
        foreach ($picks as [$score, $si, $ii]) {
            $length = mb_strlen($doc['sections'][$si]['items'][$ii]) + 1;
            if ($score === PHP_INT_MAX || $used + $length <= self::BUDGET) {
                $chosen[$si][$ii] = true;
                $used += $length;
            }
        }

        $out = [$doc['preamble']];
        foreach ($doc['sections'] as $si => $section) {
            if (!empty($chosen[$si])) {
                $items = array_values(array_intersect_key($section['items'], $chosen[$si]));
                $out[] = implode("\n", array_merge(['## ' . $section['title']], $section['notes'], $items));
            }
        }

        return implode("\n\n", $out);
    }

    /**
     * Satu produk katalog yang jelas disebut di pertanyaan (mis. "harga ferto 15"), atau null.
     *
     * @return array{name: string, url: string}|null
     */
    public static function productLink(string $query): ?array
    {
        $terms = self::terms($query, false);
        $best  = null;
        $top   = 0;
        $tie   = false;
        foreach (self::parse(self::source())['sections'] as $section) {
            if (!str_starts_with(mb_strtolower($section['title']), 'katalog armada')) {
                continue;
            }
            foreach ($section['items'] as $item) {
                if (!preg_match('/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/u', $item, $m)) {
                    continue;
                }
                $score = self::overlap($terms, self::tokens($m[1]));
                if ($score > $top) {
                    [$best, $top, $tie] = [['name' => $m[1], 'url' => $m[2]], $score, false];
                } elseif ($score > 0 && $score === $top) {
                    $tie = true;
                }
            }
        }

        return $tie ? null : $best;
    }

    /**
     * @param array<int, array{title: string, notes: string[], items: string[]}> $sections
     * @param string[] $terms
     * @param string[] $only Judul bagian (awalan) yang dipaksa ikut seluruhnya.
     * @return array<int, array{0: int, 1: int, 2: int}> [skor, indeks bagian, indeks butir]
     */
    private static function candidates(array $sections, array $terms, array $only = []): array
    {
        $picks = [];
        foreach ($sections as $si => $section) {
            $title = mb_strtolower($section['title']);
            if (self::startsWithAny($title, self::SKIP) || ($only !== [] && !self::startsWithAny($title, $only))) {
                continue;
            }
            $always  = $only === [] && self::startsWithAny($title, self::ALWAYS);
            $heading = $only !== [] || ($terms !== [] && self::overlap($terms, self::tokens($section['title'])) > 0);
            foreach ($section['items'] as $ii => $item) {
                $score = $always ? PHP_INT_MAX : max($heading ? 1 : 0, self::score($terms, $item));
                if ($score > 0) {
                    $picks[] = [$score, $si, $ii];
                }
            }
        }

        return $picks;
    }

    /** Kecocokan di nama butir (teks tautan) bernilai 3×, di isi 1×. */
    private static function score(array $terms, string $item): int
    {
        if ($terms === []) {
            return 0;
        }
        $title = preg_match('/\[([^\]]+)\]/u', $item, $m) ? $m[1] : (string) strtok(ltrim($item, '-*0123456789. '), ':');

        // Angka ("15", "22") hanya dicocokkan ke nama produk; di isi butir angka terlalu umum (durasi, payload).
        $words = array_values(array_filter($terms, static fn(string $t): bool => !ctype_digit($t)));

        return 3 * self::overlap($terms, self::tokens($title)) + self::overlap($words, self::tokens($item));
    }

    /**
     * Jumlah istilah yang muncul di kumpulan kata; kata ≥5 huruf juga cocok bila berawalan sama
     * (mis. "semprot" ~ "semprotkan").
     *
     * @param string[] $terms
     * @param array<string, true> $tokens
     */
    private static function overlap(array $terms, array $tokens): int
    {
        $count = 0;
        foreach ($terms as $term) {
            if (isset($tokens[$term])) {
                $count++;
                continue;
            }
            if (mb_strlen($term) < 5) {
                continue;
            }
            foreach (array_keys($tokens) as $token) {
                $token = (string) $token;
                if (mb_strlen($token) >= 5 && (str_starts_with($token, $term) || str_starts_with($term, $token))) {
                    $count++;
                    break;
                }
            }
        }

        return $count;
    }

    /** @return string[] */
    private static function terms(string $query, bool $expand = true): array
    {
        $stop  = array_flip(explode(' ', self::STOPWORDS));
        $terms = [];
        foreach (array_keys(self::tokens($query)) as $token) {
            $token = (string) $token; // kunci array angka ("15") menjadi int di PHP
            if (!isset($stop[$token]) && (mb_strlen($token) >= 2 || ctype_digit($token))) {
                $terms[$token] = true;
            }
        }
        if ($expand) {
            foreach (self::TOPICS as $extra => $triggers) {
                if (self::overlap(explode(' ', $triggers), $terms) > 0) {
                    $terms += array_fill_keys(explode(' ', $extra), true);
                }
            }
        }

        return array_map('strval', array_keys($terms));
    }

    /** @return array<string, true> */
    private static function tokens(string $text): array
    {
        $text = mb_strtolower((string) preg_replace('#https?://[^\s)]+#u', ' ', $text));
        $text = (string) preg_replace(['/(\d)(\p{L})/u', '/(\p{L})(\d)/u'], '$1 $2', $text);
        $text = trim((string) preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text));

        return $text === '' ? [] : array_fill_keys(explode(' ', $text), true);
    }

    /**
     * @return array{preamble: string, sections: array<int, array{title: string, notes: string[], items: string[]}>}
     */
    private static function parse(string $text): array
    {
        static $memo = [];
        $hash = md5($text);
        if (isset($memo[$hash])) {
            return $memo[$hash];
        }

        $preamble = [];
        $sections = [];
        foreach ((array) preg_split('/\R/u', $text) as $line) {
            $line = (string) $line;
            if (str_starts_with($line, '## ')) {
                $sections[] = ['title' => trim(substr($line, 3)), 'notes' => [], 'items' => []];
            } elseif (trim($line) !== '' && $sections === []) {
                $preamble[] = $line;
            } elseif (trim($line) !== '') {
                $kind                                    = preg_match('/^\s*(?:[-*]|\d+\.)\s/u', $line) ? 'items' : 'notes';
                $sections[array_key_last($sections)][$kind][] = $line;
            }
        }

        return $memo[$hash] = ['preamble' => implode("\n\n", $preamble), 'sections' => $sections];
    }

    private static function startsWithAny(string $haystack, array $prefixes): bool
    {
        foreach ($prefixes as $prefix) {
            if (str_starts_with($haystack, $prefix)) {
                return true;
            }
        }

        return false;
    }
}
