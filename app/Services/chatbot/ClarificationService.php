<?php

namespace App\Services\chatbot;

class ClarificationService
{
    public function needsClarification(string $message, array $history): bool
    {
        $historyText = implode(' ', array_column($history, 'content'));
        $combinedText = mb_strtolower($historyText . ' ' . $message);

        $hasGender = (bool) preg_match(
            '/pria|wanita|cewek|cowok|perempuan|laki|unisex|suami|istri|pacar|ibu|ayah|bapak|adik|kakak/i',
            $combinedText
        );

        $hasOccasion = (bool) preg_match(
            '/kerja|kantor|kuliah|kampus|hangout|gym|olahraga|fitness|lari|jogging|formal|kasual|pesta|date|ibadah|sholat|sehari-hari/i',
            $combinedText
        );

        $hasPreference = (bool) preg_match(
            '/segar|fresh|floral|fruity|woody|oriental|oud|musk|vanilla|sweet|manis|citrus|aquatic|green|spicy|hangat|ringan|berat|bunga|kayu/i',
            $combinedText
        );


        // Kalau user hanya menyapa
        if (
            str_word_count(trim($message)) <= 2 &&
            !$hasGender &&
            !$hasOccasion &&
            !$hasPreference
        ) {
            return true;
        }

        if (!$hasGender)
            return true;
        if (!$hasOccasion)
            return true;
        if (!$hasPreference)
            return true;

        return false;
    }

    public function generateClarifyingQuestion(string $message, array $history): string
    {
        $historyText = implode(' ', array_column($history, 'content'));
        $combinedText = mb_strtolower($historyText . ' ' . $message);

        $hasGender = (bool) preg_match(
            '/pria|wanita|cewek|cowok|perempuan|laki/i',
            $combinedText
        );

        $hasOccasion = (bool) preg_match(
            '/kerja|kantor|kuliah|kampus|hangout|gym|olahraga|fitness|lari|jogging|formal|kasual|pesta|date|ibadah|sholat|sehari-hari/i',
            $combinedText
        );

        $hasPreference = (bool) preg_match(
            '/segar|fresh|floral|fruity|woody|oriental|oud|musk|vanilla|sweet|manis|citrus|aquatic|green|spicy|hangat|ringan|berat|bunga|kayu/i',
            $combinedText
        );

        $hasTime = (bool) preg_match(
            '/pagi|siang|sore|malam/i',
            $combinedText
        );

        $hasBudget = (bool) preg_match(
            '/under\s*\d+|dibawah|di bawah|maks|budget|(\d+)\s*(rb|ribu|k|juta)/i',
            $combinedText
        );

        $missing = [];

        if (!$hasGender) {
            $missing[] = "parfum ini untuk pria atau perempuan?";
        }

        if (!$hasOccasion) {
            $missing[] = "akan dipakai untuk aktivitas apa (kerja, kuliah, olahraga, hangout, atau acara spesial)?";
        }

        if (!$hasPreference) {
            $missing[] = "lebih suka aroma seperti apa (fresh, floral, woody, citrus, manis, atau lainnya)?";
        }

        if (empty($missing)) {
            return "";
        }

        return "MasyaAllah, terima kasih sudah mempercayakan Pena untuk membantu memilih parfum Penahero. 😊\n\n"
            . "Supaya rekomendasi yang diberikan benar-benar sesuai dengan kebutuhan Anda, mohon bantu jawab beberapa pertanyaan berikut:\n\n• "
            . implode("\n• ", $missing)
            . "\n\nSemoga saya bisa membantu Anda menemukan aroma yang paling nyaman dan berkesan. 🤍";
    }
}
