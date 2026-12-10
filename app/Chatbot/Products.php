<?php

namespace App\Chatbot;

/**
 * Katalog drone untuk chatbot: daftar model (dari /llms.txt), pendeteksi nama model di teks,
 * dan lembar spesifikasi lengkap per model (dari /llms-full.txt, sumber yang sama dengan halaman detail).
 */
class Products
{
    /** Batas panjang deskripsi teknis per model di prompt. */
    private const DESCRIPTION_CHARS = 350;

    /** Baris lembar spesifikasi yang tidak dikirim ke model (tautan jadi tombol, statistik ganda). */
    private const SKIP_LINES = ['url resmi', 'ringkasan singkat', 'statistik utama'];

    /**
     * @return array<int, array{name: string, short: string, url: string}>
     */
    public static function all(): array
    {
        static $memo = null;
        if ($memo !== null) {
            return $memo;
        }
        $memo    = [];
        $catalog = false;
        foreach ((array) preg_split('/\R/u', Knowledge::source()) as $line) {
            $line = (string) $line;
            if (str_starts_with($line, '## ')) {
                $catalog = str_starts_with(mb_strtolower($line), '## katalog armada');
            } elseif ($catalog && preg_match('/^\s*-\s*\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/u', $line, $m)) {
                $memo[] = ['name' => $m[1], 'short' => trim((string) strtok($m[1], '(')), 'url' => $m[2]];
            }
        }

        return $memo;
    }

    /**
     * Model yang disebut di teks, urut sesuai kemunculan pertama.
     *
     * @param bool $byCapacity Juga kenali kapasitas tangki ("22 liter" → FERTO 22L); untuk pertanyaan pengguna.
     * @return array<int, array{name: string, short: string, url: string}>
     */
    public static function mentionedIn(string $text, bool $byCapacity = false): array
    {
        $found = [];
        foreach (self::all() as $product) {
            if (preg_match(self::pattern($product['short'], $byCapacity), $text, $m, PREG_OFFSET_CAPTURE)) {
                $found[(int) $m[0][1] * 100 + count($found)] = $product;
            }
        }
        ksort($found);

        return array_values($found);
    }

    /**
     * Lembar spesifikasi lengkap untuk model yang disebut (maks. 2), atau string kosong.
     *
     * @param array<int, array{name: string, short: string, url: string}> $products
     */
    public static function specs(array $products): string
    {
        if ($products === [] || count($products) > 2) {
            return '';
        }
        $blocks = [];
        $lines  = (array) preg_split('/\R/u', (string) \App\fds_build_llms_txt_content(true));
        foreach ($products as $product) {
            $block = self::block($lines, $product['name']);
            if ($block !== '') {
                $blocks[] = $block;
            }
        }

        return implode("\n\n", $blocks);
    }

    /**
     * @param array<int, mixed> $lines
     */
    private static function block(array $lines, string $name): string
    {
        $out = [];
        foreach ($lines as $line) {
            $line = (string) $line;
            if ($out === []) {
                if (str_starts_with($line, '### ' . $name)) {
                    $out[] = $line;
                }
                continue;
            }
            if (preg_match('/^#{2,4}\s/u', $line)) {
                break;
            }
            $label = mb_strtolower(trim((string) preg_replace('/^\s*-\s*\*\*([^:*]+):?\*\*.*$/u', '$1', $line)));
            if (trim($line) === '' || in_array($label, self::SKIP_LINES, true)) {
                continue;
            }
            if (str_contains($line, '**Deskripsi Teknis:**') && mb_strlen($line) > self::DESCRIPTION_CHARS) {
                $line = rtrim(mb_substr($line, 0, self::DESCRIPTION_CHARS)) . '…';
            }
            $out[] = $line;
        }

        return implode("\n", $out);
    }

    /** "FERTO 15L" → /\bferto[\s-]*15(?!\d)(?:\s*l(?:iter)?)?\b/; "MULTIPURPOSE" → /\bmulti[\s-]?purpose\b/. */
    private static function pattern(string $short, bool $byCapacity): string
    {
        if (preg_match('/^(\p{L}+)\s*(\d+)/u', $short, $m)) {
            $word     = preg_quote(mb_strtolower($m[1]), '/');
            $number   = $m[2];
            $capacity = $byCapacity ? "|\\b{$number}\\s*(?:l|liter)\\b" : '';

            return "/\\b{$word}[\\s\\-]*{$number}(?!\\d)(?:\\s*l(?:iter)?)?\\b{$capacity}/iu";
        }
        $word = preg_quote(mb_strtolower($short), '/');
        $word = str_replace('multipurpose', 'multi[\\s\\-]?purpose', $word);

        return "/\\b{$word}\\b/iu";
    }
}
