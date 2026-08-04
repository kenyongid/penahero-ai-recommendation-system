<?php

return [

    // Jumlah dokumen teratas yang diambil dari Chroma untuk konteks RAG
    'top_k' => 5,

    // Jumlah riwayat percakapan terakhir yang disertakan sebagai context
    'history_limit' => 5,

    // Alasan default kalau fragrance_family tidak ada di daftar / null
    'default_reason' => 'Sesuai dengan preferensi aromamu',

    // Mapping fragrance_family -> alasan rekomendasi (bahasa marketing)
    'reasons_by_family' => [
        'Fresh Aquatic'  => 'Segar sepanjang hari, cocok untuk aktivitas',
        'Fresh Citrus'   => 'Energi segar yang membangkitkan semangat',
        'Fresh Woody'    => 'Segar dengan sentuhan kayu yang natural',
        'Floral Powdery' => 'Lembut dan feminin, cocok untuk momen spesial',
        'Floral Fruity'  => 'Manis fruity yang ceria dan ekspresif',
        'Sweet Vanilla'  => 'Hangat dan nyaman seperti pelukan',
        'Woody Musky'    => 'Elegan dan menenangkan, cocok untuk ibadah',
        'Warm Spicy'     => 'Hangat penuh karakter, berkesan',
        'Oriental'       => 'Misterius dan mendalam, cocok untuk malam',
        'Oud Musky'      => 'Premium dan berkelas, aura ketenangan',
    ],

    // Fallback jawaban ketika tidak ada dokumen relevan ditemukan di vector store
    'fallback_message' => 'Hei! Saya Pena, konsultan parfum AI Penahero. Boleh ceritakan sedikit tentang aroma atau suasana yang kamu suka? Misalnya: "saya suka aroma segar untuk sehari-hari" atau "ingin parfum untuk waktu sholat". 😊',

    // Pesan ketika terjadi error tak terduga di pipeline RAG
    'error_message' => 'Maaf, Pena sedang tidak bisa menjawab saat ini. Silakan coba beberapa saat lagi ya! 🙏',

    'gradient_class_default' => 'from-emerald-800 to-green-900',
];