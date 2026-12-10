<?php

namespace App\Chatbot;

/**
 * Jawaban instan tanpa model untuk pesan singkat yang jawabannya selalu sama: sapaan, terima kasih,
 * harga/penawaran, kontak, dan alamat. Pesan yang juga menanyakan spesifikasi atau perbandingan
 * tetap dijawab model supaya tidak ada bagian pertanyaan yang terlewat.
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

    public static function match(string $question): ?string
    {
        $q     = AnswerCache::normalize($question);
        $words = $q === '' ? 0 : substr_count($q, ' ') + 1;
        if ($words === 0 || $words > self::MAX_WORDS) {
            return null;
        }

        $c = self::contact();
        if (preg_match(self::GREETING, $q)) {
            return 'Halo, terima kasih sudah menghubungi Full Drone Solutions. Silakan tanyakan soal drone FERTO, DELTAV, MULTIPURPOSE, DELFRO, jasa pemetaan, atau pelatihan pilot.';
        }
        if (preg_match(self::THANKS, $q)) {
            return "Sama-sama. Bila ada pertanyaan lain, silakan tulis di sini atau hubungi tim kami lewat WhatsApp {$c['wa']}.";
        }
        if (preg_match(self::DETAIL, $q)) {
            return null;
        }
        if (preg_match(self::PRICE, $q)) {
            $product = Knowledge::productLink($q);
            $specs   = $product ? " Spesifikasi {$product['name']} bisa dilihat di {$product['url']}." : '';

            return 'Harga unit dan jasa disesuaikan dengan konfigurasi, jumlah unit, paket pelatihan, dan kebutuhan proyek, jadi belum kami cantumkan di situs.'
                . "{$specs} Untuk penawaran resmi, termasuk pengadaan lewat e-Katalog LKPP, silakan isi formulir {$c['form']} atau hubungi tim sales lewat WhatsApp {$c['wa']} ({$c['phone']}).";
        }
        if (preg_match(self::ADDRESS, $q)) {
            return "Kantor dan workshop Full Drone Solutions berada di {$c['address']}. Sebelum berkunjung, silakan buat janji lewat WhatsApp {$c['wa']} ({$c['phone']}).";
        }
        if (preg_match(self::CONTACT, $q)) {
            return "Tim Full Drone Solutions bisa dihubungi lewat WhatsApp {$c['wa']} ({$c['phone']}), email {$c['email']}, atau formulir {$c['form']}.";
        }

        return null;
    }

    /** Pesan cadangan saat asisten tidak bisa menjawab, lengkap dengan jalur kontak. */
    public static function fallback(string $reason): string
    {
        $c = self::contact();

        return "{$reason} Silakan coba lagi sebentar lagi, atau hubungi tim kami lewat WhatsApp {$c['wa']} ({$c['phone']}) atau formulir {$c['form']}.";
    }

    /** @return array{form: string, wa: string, phone: string, email: string, address: string} */
    private static function contact(): array
    {
        $contact = \App\fds_get_global_contact();

        return [
            'form'    => home_url('/kontak/#hubungi-form'),
            'wa'      => (string) ($contact['wa_link'] ?? 'https://wa.me/628112748882'),
            'phone'   => (string) ($contact['phone'] ?? '+62 8112 748 882'),
            'email'   => (string) ($contact['email'] ?? 'marketing@fulldronesolutions.com'),
            'address' => (string) ($contact['address'] ?? ''),
        ];
    }
}
