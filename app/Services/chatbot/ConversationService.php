<?php

namespace App\Services\chatbot;

use App\Models\ChatSession;
use Illuminate\Support\Str;

class ConversationService
{
    const MAX_HISTORY = 6;
    const SESSION_KEY = 'penahero_chat';

    // START Konteks riwayat konsultasi
    public function history(string $current, array $history): string
    {
        $extractor = app(PreferenceExtractorService::class);

        $isNewTopic = preg_match(
            '/\b(saya|aku|ingin|cari|rekomendasi|butuh|tolong|parfum|mau|pingin|suka)\b/i',
            $current
        );

        if ($isNewTopic) {

            $messages = [$current];

        } else {

            $messages = collect($history)
                ->where('role', 'user')
                ->pluck('content')
                ->take(-2)
                ->push($current)
                ->all();
        }

        $state = [
            'gender' => null,
            'occasion' => null,
            'family' => null,
        ];

        foreach ($messages as $message) {

            $pref = $extractor->extract($message);

            foreach ($pref as $key => $value) {

                if (!empty($value)) {
                    $state[$key] = $value;
                }
            }
        }

        $parts = [];

        if ($state['gender']) {

            $gender = match ($state['gender']) {
                'male' => 'pria',
                'female' => 'wanita',
                'unisex' => 'unisex',
                default => $state['gender']
            };

            $parts[] = "parfum {$gender}";
        }

        if ($state['occasion']) {

            $occasion = match ($state['occasion']) {
                'Sport' => 'untuk olahraga',
                'Office' => 'untuk bekerja di kantor',
                'College' => 'untuk kuliah',
                'Prayer' => 'untuk ibadah',
                'Date' => 'untuk kencan',
                'Casual' => 'untuk hangout',
                'Formal' => 'untuk acara formal',
                default => $state['occasion']
            };

            $parts[] = $occasion;
        }

        if ($state['family']) {

            $family = match ($state['family']) {
                'Fresh' => 'dengan aroma fresh',
                'Sweet' => 'dengan aroma manis',
                'Woody' => 'dengan aroma woody',
                'Floral' => 'dengan aroma floral',
                'Musky' => 'dengan aroma musky',
                'Spicy' => 'dengan aroma spicy',
                'Oriental' => 'dengan aroma oriental',
                'Oud' => 'dengan aroma oud',
                default => $state['family']
            };

            $parts[] = $family;
        }

        return empty($parts)
            ? $current
            : implode(' ', $parts);
    }
    // END Konteks riwayat konsultasi
    // START Riwayat sesi dan database
    public function saveHistory(string $userMsg, string $botMsg): void
    {
        $history = session(self::SESSION_KEY . '.history', []);

        $history[] = [
            'role' => 'user',
            'content' => $userMsg,
        ];

        $history[] = [
            'role' => 'bot',
            'content' => mb_substr($botMsg, 0, 300),
        ];

        if (count($history) > self::MAX_HISTORY) {
            $history = array_slice($history, -self::MAX_HISTORY);
        }

        session([
            self::SESSION_KEY . '.history' => $history
        ]);
    }

    public function formatHistoryForPrompt(array $history): string
    {
        if (empty($history)) {
            return '';
        }

        $messages = collect($history)
            ->where('role', 'user')
            ->pluck('content')
            ->all();

        $extractor = app(PreferenceExtractorService::class);

        $state = [
            'gender' => null,
            'occasion' => null,
            'family' => null,
        ];

        foreach ($messages as $message) {

            $pref = $extractor->extract($message);

            foreach ($pref as $key => $value) {

                if (!empty($value)) {
                    $state[$key] = $value;
                }
            }
        }

        $summary = [];

        if ($state['gender']) {

            $gender = match ($state['gender']) {
                'male' => 'Pria',
                'female' => 'Wanita',
                'unisex' => 'Unisex',
                default => ucfirst($state['gender'])
            };

            $summary[] = "Gender: {$gender}";
        }

        if ($state['occasion']) {
            $summary[] = "Occasion: {$state['occasion']}";
        }

        if ($state['family']) {
            $summary[] = "Family: {$state['family']}";
        }

        if (empty($summary)) {
            return '';
        }

        return implode("\n", [
            "--- RINGKASAN PREFERENSI USER ---",
            ...$summary,
            "--- AKHIR RINGKASAN ---",
        ]);
    }

    public function saveToDB(
        string $userMsg,
        string $botMsg,
        array $recommendations
    ): void {

        $conversationId = session(self::SESSION_KEY.'.id') ?? (string) Str::uuid();
        session([self::SESSION_KEY.'.id' => $conversationId]);

        ChatSession::create([
            'session_id' => $conversationId,
            'user_query' => $userMsg,
            'system_response' => $botMsg,
            'recommendations' => !empty($recommendations)
                ? $recommendations
                : null,
        ]);
    }
    // END Riwayat sesi dan database

}
