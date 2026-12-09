<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiChatService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
    }

    // START Permintaan jawaban Gemini
    public function chat($prompt)
    {
        if (blank($this->apiKey)) {
            throw new \RuntimeException('GEMINI_API_KEY belum diatur.', 401);
        }

        $response = Http::withHeaders(['x-goog-api-key' => $this->apiKey])
                        ->timeout(25)->connectTimeout(4)->withoutRedirecting()
                        ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-3.6-flash:generateContent",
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
            throw new \Exception('Permintaan Gemini gagal.', $response->status());
        }

        return $response['candidates'][0]['content']['parts'][0]['text'];
    }
    // END Permintaan jawaban Gemini
}
