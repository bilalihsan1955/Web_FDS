<?php

namespace App\Chatbot;

/**
 * Jawaban instan tanpa model untuk pesan singkat yang jawabannya selalu sama: sapaan, terima kasih,
 * harga/penawaran, kontak, dan alamat. Pesan yang juga menanyakan spesifikasi atau perbandingan
 * tetap dijawab model supaya tidak ada bagian pertanyaan yang terlewat. Tautan dan nomor kontak
 * tampil sebagai tombol (Actions), bukan teks.
 */
class QuickAnswers
{
    private const MAX_WORDS = 10;

    private const POLITE   = '(?: (?:kak|ka|min|admin|fds|pak|bu|bos|gan|semua|ya|yah|banyak|sekali))*';
    private const GREETING = '/^(?:halo|hallo|helo|hai|hi|hello|pagi|siang|sore|malam|selamat (?:pagi|siang|sore|malam)|assalamualaikum(?: wr wb)?|permisi|tes|test)' . self::POLITE . '$/u';
    private const THANKS   = '/^(?:(?:oke|ok|okay|baik|siap) )?(?:terima kasih|terimakasih|makasih|thanks|thank you|thx|oke|ok|okay|siap|baik)' . self::POLITE . '$/u';
    private const DETAIL   = '/\b(?:spesifikasi|spek|spec|beda|bedanya|perbedaan|banding|bandingkan|vs|kapasitas|durasi|fitur|kegunaan|fungsi|cara|bagaimana|gimana|kenapa|mengapa|rekomendasi|cocok)\b/u';
    private const PRICE    = '/\b(?:harga|harganya|biaya|biayanya|price|pricelist|penawaran|quotation|rab|beli|membeli|pembelian|ekatalog|e katalog|lkpp)\b/u';
    private const ADDRESS  = '/\b(?:alamat\w*|kantor\w*|workshop|showroom)\b|\blokasi(?:nya)? (?:fds|kantor|perusahaan|kalian|anda|full drone|workshop)\b/u';
    private const CONTACT  = '/\b(?:kontak|hubungi|menghubungi|nomor|telepon|telpon|whatsapp|wa|email|surel|cs|sales|marketing)\b/u';

    /**
     * @return array{reply: string, contact: bool}|null
     */
    public static function match(string $question): ?array
    {
        $q     = AnswerCache::normalize($question);
        $words = $q === '' ? 0 : substr_count($q, ' ') + 1;
        if ($words === 0 || $words > self::MAX_WORDS) {
            return null;
        }

        $c = Actions::contact();
        if (preg_match(self::GREETING, $q)) {
            return self::answer('Halo, terima kasih sudah menghubungi Full Drone Solutions. Ada yang bisa kami bantu? Misalnya mencari drone untuk penyemprotan lahan, pemetaan, inspeksi aset, atau pengiriman kargo.');
        }
        if (preg_match(self::THANKS, $q)) {
            return self::answer('Sama-sama. Bila ada pertanyaan lain soal drone atau layanan kami, silakan tulis di sini.');
        }
        if (preg_match(self::DETAIL, $q)) {
            return null;
        }
        if (preg_match(self::PRICE, $q)) {
            return self::answer(
                'Harga unit dan jasa disesuaikan dengan konfigurasi, jumlah unit, paket pelatihan, dan kebutuhan proyek, jadi tidak kami cantumkan di situs. '
                . 'Tim sales kami akan menyiapkan penawaran resmi, termasuk untuk pengadaan lewat e-Katalog LKPP.' . "\n\n"
                . 'Supaya rekomendasinya tepat, boleh ceritakan kebutuhan Anda: jenis pekerjaan (penyemprotan, pemetaan, inspeksi, atau kargo) dan perkiraan luas area per hari?',
                true,
            );
        }
        if (preg_match(self::ADDRESS, $q)) {
            return self::answer("Kantor dan workshop Full Drone Solutions berada di {$c['address']}.\n\nSebelum berkunjung, silakan buat janji dengan tim kami lewat tombol WhatsApp di bawah.", true);
        }
        if (preg_match(self::CONTACT, $q)) {
            return self::answer("Tim Full Drone Solutions bisa dihubungi lewat:\n- **WhatsApp:** {$c['phone']}\n- **Email:** {$c['email']}\n\nAnda juga bisa langsung menekan tombol di bawah.", true);
        }

        return null;
    }

    /** Pesan cadangan saat asisten tidak bisa menjawab; widget menampilkan tombol kontak di bawahnya. */
    public static function fallback(string $reason): string
    {
        return "{$reason} Silakan coba lagi sebentar lagi, atau hubungi tim kami lewat tombol di bawah.";
    }

    /** @return array{reply: string, contact: bool} */
    private static function answer(string $reply, bool $contact = false): array
    {
        return ['reply' => $reply, 'contact' => $contact];
    }
}
