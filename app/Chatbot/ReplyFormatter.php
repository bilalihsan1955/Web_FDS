<?php

namespace App\Chatbot;

/**
 * Merapikan jawaban model menjadi markdown sederhana yang dirender widget dengan aman:
 * paragraf, daftar "- " / "1. ", dan **tebal**. URL, nomor telepon, dan email tidak ditulis di
 * teks; kalimat kontak diganti ajakan ke tombol di bawah jawaban (lihat Actions).
 */
class ReplyFormatter
{
    public const CTA  = 'Untuk penawaran resmi atau konsultasi, silakan hubungi tim sales kami melalui tombol di bawah.';
    public const MORE = 'Detail lengkapnya bisa dilihat melalui tombol di bawah.';

    private const URL     = '~(?:https?://|www\.)\S*[^\s.,;:!?)]|\b[\w.-]+\.(?:local|com|co\.id|id|me)\b(?:/\S*[^\s.,;:!?)])?~iu';
    private const PHONE   = '/(?:\+62|\b62|\b0)\s?8[\d\s\-]{7,14}\d/u';
    private const EMAIL   = '/\b[\w.+-]+@[\w-]+\.[\w.]+\b/u';
    private const CONTACT = '/\b(?:hubungi|sales|formulir|whatsapp|wa|kontak|telepon|telp|email|surel)\b/iu';
    private const CLOSING = '/^(?:Untuk (?:menentukan|memilih|rekomendasi|penawaran)|Tim (?:sales|kami)|Supaya|Agar|Boleh|Apakah|Mohon|Silakan|Bisakah|Bila Anda|Jika Anda|Kalau boleh)\b/u';
    private const LINKISH = '/\b(?:detail|selengkapnya|halaman|kunjungi|lihat|tautan|link|informasi lebih lanjut)\b/iu';

    public static function clean(string $text): string
    {
        $text = (string) preg_replace('/<think>.*?<\/think>/s', '', $text);
        $text = (string) preg_replace('/^\s*<\/?think>\s*/m', '', $text);
        $text = (string) preg_replace('/\[([^\]]+)\]\(([^)\s]+)\)/u', '$1', $text);
        $text = self::normalizeMarkdown($text);
        $text = self::replaceContactDetails($text);
        $text = self::detachClosing(self::officialNames($text));
        $text = trim((string) preg_replace("/\n{3,}/", "\n\n", $text));

        // Disaring per baris: fds_scrub_legacy_text() meringkas spasi berurutan, termasuk "\n\n" antarparagraf.
        return implode("\n", array_map(
            static fn(string $line): string => trim($line) === '' ? '' : (string) fds_scrub_legacy_text($line),
            explode("\n", $text),
        ));
    }

    /** Nama model ditulis persis seperti katalog ("Deltav" → "DELTAV"), bukan versi yang diubah model. */
    private static function officialNames(string $text): string
    {
        $names = array_unique(array_map(static fn(array $p): string => (string) strtok($p['short'], ' '), Products::all()));
        foreach ($names as $name) {
            $text = (string) preg_replace('/\b' . preg_quote($name, '/') . '\b/iu', $name, $text);
        }

        return $text;
    }

    /** Pertanyaan/ajakan penutup yang menempel di poin terakhir dipindah ke paragraf sendiri. */
    private static function detachClosing(string $text): string
    {
        $lines = explode("\n", rtrim($text));
        $last  = count($lines) - 1;
        if (!str_starts_with($lines[$last], '- ')) {
            return $text;
        }
        $parts = (array) preg_split('/(?<=[.!?])\s+(?=\p{Lu})/u', $lines[$last]);
        for ($j = 1; $j < count($parts); $j++) {
            if (preg_match(self::CLOSING, (string) $parts[$j]) || str_ends_with((string) $parts[$j], '?')) {
                $lines[$last] = implode(' ', array_slice($parts, 0, $j));
                $lines[]      = '';
                $lines[]      = implode(' ', array_slice($parts, $j));
                break;
            }
        }

        return implode("\n", $lines);
    }

    /** Judul → baris tebal, semua jenis poin → "- ", poin yang menempel di tengah kalimat dipecah ke baris baru. */
    private static function normalizeMarkdown(string $text): string
    {
        $text = str_replace(["\r\n", '__'], ["\n", '**'], $text);
        $text = (string) preg_replace('/^\s*#{1,6}\s*(.+?)\s*#*\s*$/mu', '**$1**', $text);
        $text = (string) preg_replace('/^[ \t]*[*•+‣▪][ \t]+/mu', '- ', $text);
        $text = (string) preg_replace('/(?<=[:.;])[ \t]+(?:[*•][ \t]+(?=\S)|-[ \t]+(?=\*\*))/u', "\n- ", $text);
        $text = (string) preg_replace('/\*\*\s*\*\*/u', '', $text);
        $text = (string) preg_replace('/(?<!\*)\*(?!\*)/u', '', $text);
        if (substr_count($text, '**') % 2 === 1) {
            $last = (int) strrpos($text, '**');
            $text = substr($text, 0, $last) . substr($text, $last + 2);
        }

        return (string) preg_replace('/^-\s*:\s*/mu', '- ', $text);
    }

    /**
     * Kalimat/poin yang memuat URL, nomor telepon, atau email: soal kontak → satu ajakan ke tombol kontak;
     * rujukan ke halaman ("detail ada di ...") → satu ajakan ke tombol produk; selain itu URL-nya saja dibuang.
     */
    private static function replaceContactDetails(string $text): string
    {
        $lines = explode("\n", $text);
        $used  = [];
        foreach ($lines as $i => $line) {
            $parts = (array) preg_split('/(?<=[.!?])\s+(?=\p{Lu}|\*\*)/u', $line);
            foreach ($parts as $j => $sentence) {
                $sentence = (string) $sentence;
                $details  = preg_match(self::URL, $sentence) || preg_match(self::PHONE, $sentence) || preg_match(self::EMAIL, $sentence);
                if (!$details) {
                    continue;
                }
                $replacement = preg_match(self::CONTACT, $sentence) ? self::CTA : (preg_match(self::LINKISH, $sentence) ? self::MORE : null);
                if ($replacement !== null) {
                    $parts[$j]          = isset($used[$replacement]) ? '' : $replacement;
                    $used[$replacement] = true;
                    continue;
                }
                $sentence  = (string) preg_replace([self::URL, '/\(\s*\)/u'], '', $sentence);
                $parts[$j] = trim((string) preg_replace('/\s+(?:di|pada|melalui|lihat|kunjungi)\s*([:.]?)\s*$/u', '$1', $sentence));
            }
            $lines[$i] = trim(implode(' ', array_filter($parts, static fn($p): bool => trim((string) $p) !== '')));
            if (preg_match('/^-\s*$/', $lines[$i])) {
                $lines[$i] = '';
            }
        }

        return implode("\n", $lines);
    }
}
