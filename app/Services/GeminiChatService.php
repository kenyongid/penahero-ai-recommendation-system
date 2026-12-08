<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiChatService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    // START Permintaan jawaban Gemini
    public function chat($prompt)
    {
        if (blank($this->apiKey)) {
            throw new \RuntimeException('GEMINI_API_KEY belum diatur.', 401);
        }

        $response = Http::timeout(90)
                        ->connectTimeout(10)
                        ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-3.6-flash:generateContent?key={$this->apiKey}",
                [
                    "contents" => [
                        [
                            "parts" => [
                                [
                                    "text" => $prompt
                                ]
                            ]
                        ]
                    ]
                ]
            );

        if (!$response->successful()) {
            throw new \Exception($response->body(), $response->status());
        }

        return $response['candidates'][0]['content']['parts'][0]['text'];
    }
    // END Permintaan jawaban Gemini
}
