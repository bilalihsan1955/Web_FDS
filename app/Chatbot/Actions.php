<?php

namespace App\Chatbot;

/**
 * Tombol di bawah jawaban chatbot: produk yang dibahas, minta penawaran, dan WhatsApp sales.
 * Model tidak menulis URL atau nomor telepon di teks; tautan selalu tampil sebagai tombol yang bisa ditekan.
 */
class Actions
{
    private const MAX_PRODUCTS = 2;

    /** Pertanyaan dengan niat beli/kontak → tampilkan tombol kontak. */
    private const INTENT = '/\b(?:harga\w*|biaya\w*|beli|membeli|pembelian|penawaran|quotation|order|pesan|demo|konsultasi|kontak|hubungi|sales|whatsapp|wa|formulir|pengadaan|ekatalog|katalog lkpp|lkpp|alamat\w*|kantor\w*)\b/u';

    /** Jawaban yang mengarahkan ke tim sales → tampilkan tombol kontak. */
    private const REFERRAL = '/\b(?:tim sales|formulir|whatsapp|hubungi|penawaran resmi|konsultasi)\b/u';

    /**
     * @return array<int, array{label: string, url: string, kind: string}>
     */
    public static function build(string $question, string $reply, bool $contact = false): array
    {
        // Tanpa teks (tombol cadangan widget di setiap halaman) katalog tidak perlu dibaca sama sekali.
        $products = $reply . $question === '' ? [] : (Products::mentionedIn($reply) ?: Products::mentionedIn($question, true));
        $actions  = [];
        if (count($products) > self::MAX_PRODUCTS) {
            $actions[] = ['label' => 'Lihat Katalog Drone', 'url' => home_url('/produk/'), 'kind' => 'product'];
        } else {
            foreach ($products as $product) {
                $actions[] = ['label' => 'Lihat ' . $product['short'], 'url' => $product['url'], 'kind' => 'product'];
            }
        }

        // Model spesifik direkomendasikan/dibahas → langsung tawarkan jalur penawaran di sampingnya.
        $contact = $contact
            || ($products !== [] && count($products) <= self::MAX_PRODUCTS)
            || preg_match(self::INTENT, AnswerCache::normalize($question))
            || preg_match(self::REFERRAL, mb_strtolower($reply));
        if ($contact) {
            $c         = self::contact();
            $actions[] = ['label' => 'Minta Penawaran', 'url' => $c['form'], 'kind' => 'form'];
            $actions[] = ['label' => 'WhatsApp Sales', 'url' => $c['wa'], 'kind' => 'whatsapp'];
            if (is_email($c['email']) && preg_match('/\b(?:email|e mail|surel)\b/u', AnswerCache::normalize($question))) {
                $actions[] = ['label' => 'Kirim Email', 'url' => 'mailto:' . $c['email'], 'kind' => 'email'];
            }
        }

        return $actions;
    }

    /** @return array{form: string, wa: string, phone: string, email: string, address: string} */
    public static function contact(): array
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
