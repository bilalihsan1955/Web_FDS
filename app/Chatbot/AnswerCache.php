<?php

namespace App\Chatbot;

/**
 * Cache jawaban untuk pertanyaan pembuka (pesan pertama tanpa riwayat), misalnya "apa itu FERTO 15?".
 *
 * Pertanyaan yang sama (setelah dinormalkan) dijawab seketika tanpa memanggil model. Kunci cache
 * memuat sidik jari aturan, kontak, isi /llms.txt, dan pengaturan model, jadi jawaban lama otomatis
 * tidak dipakai lagi saat data drone, kontak, atau pengaturan chatbot berubah. Pertanyaan lanjutan
 * tidak di-cache karena jawabannya bergantung pada percakapan sebelumnya.
 */
class AnswerCache
{
    private const MAX_QUESTION_CHARS = 300;

    public function __construct(private array $settings) {}

    /**
     * @param array<int, array{role: string, content: string}> $history Riwayat yang sudah disanitasi.
     */
    public function key(array $history): ?string
    {
        if ((int) $this->settings['cache_hours'] <= 0 || count($history) !== 1) {
            return null;
        }
        $question = self::normalize($history[0]['content']);
        if ($question === '' || mb_strlen($question) > self::MAX_QUESTION_CHARS) {
            return null;
        }

        return 'fds_chat_ans_' . md5(Assistant::fingerprint($this->settings) . '|' . $question);
    }

    /** @return array{reply: string, model: string}|null */
    public function get(?string $key): ?array
    {
        $hit = $key !== null ? get_transient($key) : false;

        return is_array($hit) && isset($hit['reply'], $hit['model']) ? $hit : null;
    }

    public function put(?string $key, array $answer): void
    {
        if ($key !== null) {
            set_transient($key, ['reply' => $answer['reply'], 'model' => $answer['model']], (int) $this->settings['cache_hours'] * HOUR_IN_SECONDS);
        }
    }

    /** Huruf kecil, tanpa tanda baca, spasi tunggal: "Apa itu FERTO-15?" → "apa itu ferto 15". */
    public static function normalize(string $text): string
    {
        $text = (string) preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower($text));

        return trim($text);
    }
}
