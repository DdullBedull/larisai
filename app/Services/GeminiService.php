<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    public function generate(string $prompt): string
    {
        $key = config('services.gemini.key');
        $model = config('services.gemini.model');

        if (! $key) {
            throw new \RuntimeException('GEMINI_API_KEY belum diisi di .env.');
        }

        $response = Http::withHeaders(['x-goog-api-key' => $key])
        ->timeout(30)
        ->retry(3, 1500, fn ($e) => $e instanceof \Illuminate\Http\Client\RequestException
            && in_array($e->response->status(), [429, 500, 503]), throw: false)
        ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
            'contents' => [['parts' => [['text' => $prompt]]]],
        ]);

        if ($response->failed()) {
            $msg = $response->json('error.message') ?? 'Gagal menghubungi Gemini.';
            throw new \RuntimeException($msg);
        }

        $text = $response->json('candidates.0.content.parts.0.text');
        if (! $text) {
            throw new \RuntimeException('Gemini tidak mengembalikan teks.');
        }

        return trim($text);
    }
}