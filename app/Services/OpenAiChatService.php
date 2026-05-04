<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenAiChatService
{
    public function chat(string $prompt, ?string $model = null): string
    {
        $apiKey = (string) config('services.openai.api_key');
        if (trim($apiKey) === '') {
            throw new \RuntimeException('OPENAI_API_KEY belum diset.');
        }

        $baseUrl = rtrim((string) config('services.openai.base_url', 'https://api.openai.com/v1'), '/');
        $model = $model ?: (string) config('services.openai.model', 'gpt-4o-mini');

        $response = Http::timeout(60)
            ->acceptJson()
            ->withToken($apiKey)
            ->post($baseUrl . '/responses', [
                'model' => $model,
                'input' => [
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
            ]);

        if (!$response->successful()) {
            $message = $response->json('error.message') ?? $response->body();
            throw new \RuntimeException('OpenAI error: ' . $message);
        }

        $text = $this->extractText((array) $response->json());
        if (!is_string($text) || trim($text) === '') {
            throw new \RuntimeException('OpenAI response kosong.');
        }

        return trim($text);
    }

    private function extractText(array $json): ?string
    {
        $text = data_get($json, 'output_text');
        if (is_string($text)) {
            return $text;
        }

        $text = data_get($json, 'output.0.content.0.text');
        if (is_string($text)) {
            return $text;
        }

        $text = data_get($json, 'choices.0.message.content');
        if (is_string($text)) {
            return $text;
        }

        return null;
    }
}
