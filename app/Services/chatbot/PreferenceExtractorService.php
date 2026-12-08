<?php

namespace App\Services\chatbot;

class PreferenceExtractorService
{
    // START Ekstraksi preferensi parfum
    public function extract(string $message): array
    {
        $message = strtolower(trim($message));

        return [

            'gender' => $this->gender($message),
            'occasion' => $this->occasion($message),
            'family' => $this->family($message),
            'time' => $this->time($message),
            'mood' => $this->mood($message),
            'budget' => $this->budget($message),
            'gift' => $this->gift($message),

        ];
    }
    // END Ekstraksi preferensi parfum

    private function gender($msg)
    {
        if (preg_match('/unisex|couple|pasangan|berdua/i', $msg))
            return 'unisex';

        if (preg_match('/wanita|cewek|perempuan|istri|ibu|putri|girl|lady|female/i', $msg))
            return 'female';

        if (preg_match('/cowok|pria|laki|suami|ayah|boy|male|gentleman/i', $msg))
            return 'male';

        return null;
    }

    private function occasion($msg)
    {
        if (preg_match('/kantor|kerja|meeting|office|bisnis|interview|wfh/i', $msg))
            return 'Office';

        if (preg_match('/kuliah|kampus|kelas|college|ngampus/i', $msg))
            return 'College';

        if (preg_match('/hangout|nongkrong|jalan|mall|cafe|casual/i', $msg))
            return 'Casual';

        if (preg_match('/olahraga|gym|fitness|lari|jogging|sport/i', $msg))
            return 'Sport';

        if (preg_match('/nikahan|wedding|party|pesta|formal|seminar|wisuda/i', $msg))
            return 'Formal';

        if (preg_match('/ibadah|shalat|sholat|masjid|kajian|umroh|haji/i', $msg))
            return 'Prayer';

        if (preg_match('/travel|travelling|liburan|holiday|vacation/i', $msg))
            return 'Travel';

        return null;
    }

    private function family($msg)
    {
        // Fresh
        if (preg_match('/fresh|segar|clean|bersih|pantai|beach|laut|ocean|marine|aquatic|angin laut|ombak|hujan/i', $msg))
            return 'Fresh';

        // Citrus
        if (preg_match('/citrus|jeruk|lemon|orange|bergamot|grapefruit/i', $msg))
            return 'Citrus';

        // Floral
        if (preg_match('/floral|bunga|mawar|rose|lavender|jasmine|magnolia|peony/i', $msg))
            return 'Floral';

        // Woody
        if (preg_match('/woody|kayu|cedar|sandalwood|vetiver/i', $msg))
            return 'Woody';

        // Sweet
        if (preg_match('/sweet|manis|vanilla|caramel|almond|gourmand/i', $msg))
            return 'Sweet';

        // Musky
        if (preg_match('/musk|musky|powdery|bedak/i', $msg))
            return 'Musky';

        if (preg_match('/oud/i', $msg))
            return 'Oud';

        if (preg_match('/oriental|amber/i', $msg))
            return 'Oriental';

        if (preg_match('/spicy|rempah|hangat|pepper|cardamom|cinnamon/i', $msg))
            return 'Spicy';

        return null;
    }

    private function time($msg)
    {
        if (preg_match('/subuh|pagi|morning/i', $msg))
            return 'Morning';

        if (preg_match('/siang|dzuhur|afternoon/i', $msg))
            return 'Afternoon';

        if (preg_match('/sore|ashar|evening/i', $msg))
            return 'Evening';

        if (preg_match('/malam|isya|maghrib|night/i', $msg))
            return 'Night';

        return null;
    }

    private function mood($msg)
    {
        if (preg_match('/tenang|kalem|calm|adem|nyaman|comfort|cozy|soft|lembut|tidak menyengat|ringan|halus/i', $msg))
            return 'Calm';

        if (preg_match('/ceria|happy|fun|playful/i', $msg))
            return 'Cheerful';

        if (preg_match('/ganteng|elegan|mewah|luxury|premium|dewasa|mature/i', $msg))
            return 'Elegant';

        if (preg_match('/romantis|romantic|seksi|sensual|menggoda/i', $msg))
            return 'Romantic';

        if (preg_match('/maskulin|alpha|gentleman/i', $msg))
            return 'Masculine';

        if (preg_match('/feminin|feminine/i', $msg))
            return 'Feminine';

        if (preg_match('/percaya diri|confident|karismatik|berwibawa/i', $msg))
            return 'Confident';

        if (preg_match('/energi|energik|semangat|sporty/i', $msg))
            return 'Energetic';

        return null;
    }

    private function budget($msg)
    {
        if (preg_match('/(\d+)\s*(rb|ribu|k)/i', $msg, $m))
            return intval($m[1]) * 1000;

        if (preg_match('/(\d+)\s*(jt|juta)/i', $msg, $m))
            return intval($m[1]) * 1000000;

        return null;
    }

    private function gift($msg)
    {
        if (preg_match('/hadiah|gift|kado|ulang tahun|anniversary|buat pacar|buat istri|buat suami|buat ibu|buat ayah|buat teman/i', $msg))
            return true;

        return false;
    }
}