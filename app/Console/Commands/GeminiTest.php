<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\GeminiChatService;

class GeminiTest extends Command
{
    protected $signature = 'gemini:test';

    protected $description = 'Test Gemini';

    public function handle(GeminiChatService $gemini)
    {
        $answer = $gemini->chat("Halo");

        dump($answer);
    }
}