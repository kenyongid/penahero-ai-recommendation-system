<?php

namespace App\Services\chatbot;

class DomainService
{

    public function isOutOfDomain(string $message): bool
    {


        $message = mb_strtolower($message);

        // whitelist (kata yang masih dianggap domain parfum)
        $domainKeywords = [

            // umum
            'parfum',
            'perfume',
            'aroma',
            'wangi',
            'fragrance',
            'notes',
            'top note',
            'middle note',
            'base note',

            // karakter aroma
            'fresh',
            'aquatic',
            'citrus',
            'woody',
            'floral',
            'oriental',
            'amber',
            'vanilla',
            'oud',
            'musk',
            'powdery',
            'spicy',
            'sweet',

            // konsultasi
            'rekomendasi',
            'rekomendasi parfum',
            'cocok',
            'wangi apa',
            'bau apa',
            'tahan lama',
            'longevity',
            'projection',
            'sillage',
            'gender',
            'pria',
            'wanita',
            'cowok',
            'cewek',
            'unisex',
            'hadiah',
            'gift',
            'office',
            'kantor',
            'kerja',
            'kuliah',
            'hangout',
            'malam',
            'siang',
            'ibadah',
            'sholat',

            // transaksi
            'harga',
            'price',
            'bundle',
            'diskon',
            'promo',
            'stok',
            'beli',
            'checkout',
            'order',

            // brand
            'penahero',
            'pena',
            'pnhr',

            // seluruh nama produk
            'him',
            'shock everyone',
            'history',
            'coldgaze',
            'dream chaser',
            'a piece of heaven',
            'feels like a dream',
            'know your place',
            'angels wings',
            'limes spring',
            'memory',
            'blvr',
            'fajr',
            'dzuhr',
            'ashr',
            'maghrib',
            'isya'

        ];

        foreach ($domainKeywords as $keyword) {
            if (str_contains($message, $keyword)) {
                return false;
            }
        }

        // blacklist (pertanyaan umum)
        $generalWords = [
            'presiden',
            'wakil presiden',
            'menteri',
            'gubernur',
            'bupati',
            'walikota',
            'amerika',
            'indonesia',
            'negara',
            'politik',

            'matematika',
            'fisika',
            'kimia',
            'biologi',

            'laravel',
            'php',
            'python',
            'java',
            'javascript',

            'siapa',
            'kapan',
            'mengapa',
            'kenapa',
            'berapa umur',
            'dimana',
            'ibu kota'
        ];

        foreach ($generalWords as $keyword) {
            if (str_contains($message, $keyword)) {
                return true;
            }
        }

        return false;
    }

}