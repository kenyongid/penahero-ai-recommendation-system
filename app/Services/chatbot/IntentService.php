<?php

namespace App\Services\chatbot;

class IntentService
{
    // START Intent konsultasi
    public function detect(string $message): string
    {
        $msg = mb_strtolower(trim($message));

        // Sapaan
        if (preg_match('/^(hai|halo|hi|hello|hey|hei|assalamualaikum|wa\'alaikum|selamat pagi|selamat sore|selamat malam)\b/i', $msg)) {
            return 'greeting';
        }

        // Terima kasih
        if (preg_match('/\b(terima kasih|makasih|thanks|thank you|tengkyu)\b/i', $msg)) {
            return 'thanks';
        }


        return 'consultation';
    }

    public function handleSpecialIntent(string $intent, string $message): array
    {
        return match ($intent) {

            'greeting' => [
                'message' => "Wa'alaikumsalam! 👋 Selamat datang di Penahero!\n\nSaya Pena, konsultan parfum AI yang siap membantu kamu menemukan wewangian yang paling sesuai.\n\nCeritakan saja — parfum untuk siapa, momen apa, atau aroma seperti apa yang kamu bayangkan. Semakin detail, semakin tepat rekomendasinya! 🌿",
                'recommendations' => [],
                'next_step' => 0,
            ],

            'thanks' => [
                'message' => "Sama-sama! Senang bisa membantu kamu menemukan parfum yang tepat 🌿\n\nKalau ada pertanyaan lain tentang koleksi Penahero, jangan sungkan untuk tanya ya!",
                'recommendations' => [],
                'next_step' => 0,
            ],


            default => [
                'message' => 'Ada yang bisa saya bantu? Ceritakan preferensimu dan saya akan carikan parfum yang paling sesuai! 😊',
                'recommendations' => [],
                'next_step' => 0,
            ],
        };

    }
    // END Intent konsultasi
}
