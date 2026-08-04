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

    public function embed($text)
    {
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
            throw new \Exception($response->body());
        }

        return $response['embedding']['values'];
    }
}