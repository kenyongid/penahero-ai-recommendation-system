<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiEmbeddingService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    // START Embedding Gemini
    public function embed($text)
    {
        if (blank($this->apiKey)) {
            throw new \RuntimeException('GEMINI_API_KEY belum diatur.', 401);
        }

        $response = Http::withHeaders(['x-goog-api-key' => $this->apiKey])
            ->timeout(10)->connectTimeout(4)->withoutRedirecting()->post(
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-embedding-001:embedContent",
            [
                "content" => [
                    "parts" => [
                        [
                            "text" => $text
                        ]
                    ]
                ]
            ]
        );

        if (!$response->successful()) {
            throw new \Exception('Permintaan Gemini gagal.', $response->status());
        }

        return $response['embedding']['values'];
    }
    // END Embedding Gemini
}
