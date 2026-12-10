<?php

namespace App\Chatbot;

/**
 * Klien HTTP minimal untuk API Ollama (/api/chat, /api/tags) lewat WordPress HTTP API.
 */
class OllamaClient
{
    private string $baseUrl;

    public function __construct(?string $baseUrl = null)
    {
        $this->baseUrl = untrailingslashit($baseUrl ?? (string) Settings::get()['ollama_url']);
    }

    /**
     * Kirim percakapan ke model dan kembalikan jawaban lengkap (tanpa streaming).
     *
     * @param array<int, array{role: string, content: string}> $messages
     * @return array{content: string, model: string, eval_count: int, total_ms: int}
     *
     * Jawaban kosong karena jatah token habis dilempar sebagai RuntimeException.
     *
     * @throws \RuntimeException bila server tidak terjangkau atau mengembalikan galat.
     */
    public function chat(string $model, array $messages, array $options = [], int $timeout = 120): array
    {
        $payload = [
            'model'      => $model,
            'messages'   => $messages,
            'stream'     => false,
            'think'      => false,
            'keep_alive' => '30m',
            'options'    => $options,
        ];

        try {
            $data = $this->post('/api/chat', $payload, $timeout);
        } catch (\RuntimeException $e) {
            // Model tanpa mode "berpikir" menolak parameter think → ulangi tanpa parameter itu.
            if (stripos($e->getMessage(), 'think') === false) {
                throw $e;
            }
            unset($payload['think']);
            $data = $this->post('/api/chat', $payload, $timeout);
        }

        $content = (string) ($data['message']['content'] ?? '');
        if (trim($content) === '' && ($data['done_reason'] ?? '') === 'length') {
            // Model "berpikir" (mis. DeepSeek-R1) tetap menalar walau think:false dan bisa menghabiskan
            // seluruh jatah token sebelum menulis jawaban.
            throw new \RuntimeException("Model {$model} kehabisan token sebelum menulis jawaban. Naikkan 'Panjang jawaban maks.' atau pakai model Qwen.");
        }

        return [
            'content'    => $content,
            'model'      => (string) ($data['model'] ?? $model),
            'eval_count' => (int) ($data['eval_count'] ?? 0),
            'total_ms'   => (int) round(((int) ($data['total_duration'] ?? 0)) / 1e6),
        ];
    }

    /**
     * Daftar model yang sudah terpasang di server Ollama.
     *
     * @return string[]
     */
    public function models(int $timeout = 3): array
    {
        $response = wp_remote_get($this->baseUrl . '/api/tags', ['timeout' => $timeout]);
        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            return [];
        }
        $data = json_decode((string) wp_remote_retrieve_body($response), true);

        return array_values(array_filter(array_map(
            static fn($m) => is_array($m) ? (string) ($m['name'] ?? '') : '',
            (array) ($data['models'] ?? []),
        )));
    }

    private function post(string $path, array $payload, int $timeout): array
    {
        $response = wp_remote_post($this->baseUrl . $path, [
            'timeout' => $timeout,
            'headers' => ['Content-Type' => 'application/json'],
            'body'    => (string) wp_json_encode($payload),
        ]);
        if (is_wp_error($response)) {
            throw new \RuntimeException('Server Ollama tidak terjangkau: ' . $response->get_error_message());
        }

        $code = (int) wp_remote_retrieve_response_code($response);
        $data = json_decode((string) wp_remote_retrieve_body($response), true);
        if ($code !== 200 || !is_array($data)) {
            $error = is_array($data) ? (string) ($data['error'] ?? '') : '';
            throw new \RuntimeException("Ollama HTTP {$code}" . ($error !== '' ? ": {$error}" : ''));
        }

        return $data;
    }
}
