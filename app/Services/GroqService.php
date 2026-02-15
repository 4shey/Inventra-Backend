<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class GroqService
{
    protected string $apiKey;
    protected string $endpoint = 'https://api.groq.com/openai/v1/chat/completions';
    protected string $cachePrefix = 'groq_history_';
    protected int $cacheTtl;

    public function __construct()
    {
        $this->apiKey   = config('services.groq.api_key');
        $this->cacheTtl = config('services.groq.cache_ttl', 3600);

        if (!$this->apiKey) {
            throw new \Exception('GROQ_API_KEY belum diset di .env');
        }
    }

    /* =======================
     * CORE CHAT (NON STREAM)
     * ======================= */
    public function sendMessage(
        string $message,
        ?string $sessionId = null,
        ?string $model = null,
        ?int $maxTokens = null
    ): array {
        $sessionId ??= $this->generateSessionId();

        $messages = $this->buildMessages($sessionId, $message);

        $payload = [
            'model'       => $model ?? config('services.groq.default_model'),
            'messages'    => $messages,
            'temperature' => (float) config('services.groq.default_temperature'),
            'max_tokens'  => (int) ($maxTokens ?? config('services.groq.default_max_tokens')),
        ];

        $response = Http::withToken($this->apiKey)
            ->timeout(60)
            ->post($this->endpoint, $payload);

        if (!$response->successful()) {
            throw new \Exception($response->body());
        }

        $content = $response['choices'][0]['message']['content'] ?? '';

        $this->saveHistory($sessionId, $message, $content);

        return [
            'session_id' => $sessionId,
            'message'    => $content,
        ];
    }

    /* =======================
     * STREAMING CHAT
     * ======================= */
public function sendMessageStream(
    string $message,
    ?string $sessionId = null,
    ?string $model = null,
    ?int $maxTokens = null
): \Generator {
    $sessionId ??= $this->generateSessionId();
    $messages = $this->buildMessages($sessionId, $message);

    $payload = [
        'model'       => $model ?? config('services.groq.default_model'),
        'messages'    => $messages,
        'temperature' => (float) config('services.groq.default_temperature'),
        'max_tokens'  => (int) ($maxTokens ?? config('services.groq.default_max_tokens')),
        'stream'      => true,
    ];

    $buffer = [];
    $full   = '';

    $ch = curl_init($this->endpoint);
    curl_setopt_array($ch, [
        CURLOPT_POST       => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_RETURNTRANSFER => false,
        CURLOPT_WRITEFUNCTION => function ($_, $data) use (&$buffer, &$full) {
            foreach (explode("\n", $data) as $line) {
                if (!str_starts_with($line, 'data: ')) continue;

                $json = trim(substr($line, 6));
                if ($json === '[DONE]') continue;

                $chunk = json_decode($json, true);
                $text  = $chunk['choices'][0]['delta']['content'] ?? '';

                if ($text !== '') {
                    $buffer[] = $text;
                    $full .= $text;
                }
            }
            return strlen($data); // ⬅️ WAJIB INT
        },
    ]);

    curl_exec($ch);
    curl_close($ch);

    foreach ($buffer as $text) {
        yield $text;
    }

    $this->saveHistory($sessionId, $message, $full);
}



    /* =======================
     * MESSAGE BUILDER (PENTING)
     * ======================= */
    protected function buildMessages(string $sessionId, string $userMessage): array
    {
        return array_merge(
            [
                [
                    'role'    => 'system',
                    'content' => config('services.groq.system_prompt'),
                ],
            ],
            $this->getHistory($sessionId),
            [
                [
                    'role'    => 'user',
                    'content' => $userMessage,
                ],
            ]
        );
    }

    /* =======================
     * HISTORY
     * ======================= */
    public function getHistory(string $sessionId): array
    {
        return Cache::get($this->cachePrefix . $sessionId, []);
    }

    protected function saveHistory(string $sessionId, string $user, string $assistant): void
    {
        $history = $this->getHistory($sessionId);

        $history[] = ['role' => 'user', 'content' => $user];
        $history[] = ['role' => 'assistant', 'content' => $assistant];

        Cache::put($this->cachePrefix . $sessionId, $history, $this->cacheTtl);
    }

    public function clearHistory(string $sessionId): void
    {
        Cache::forget($this->cachePrefix . $sessionId);
    }

    protected function generateSessionId(): string
    {
        return 'inventra_' . uniqid();
    }
}
