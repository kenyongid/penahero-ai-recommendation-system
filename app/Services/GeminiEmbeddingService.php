<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiEmbeddingService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    // START Embedding Gemini
    public function embed($text)
    {
        if (blank($this->apiKey)) {
            throw new \RuntimeException('GEMINI_API_KEY belum diatur.', 401);
        }

        $response = Http::post(
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-embedding-001:embedContent?key={$this->apiKey}",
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
            throw new \Exception($response->body(), $response->status());
        }

        return $response['embedding']['values'];
    }
    // END Embedding Gemini
}
