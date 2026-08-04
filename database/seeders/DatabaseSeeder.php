<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Categories ───
        $prayer   = Category::create(['name' => 'Prayer Edition', 'slug' => 'prayer-edition']);
        $signature = Category::create(['name' => 'Signature',     'slug' => 'signature']);

        // ─── Products ───
        $products = [
            // Prayer Edition
            [
                'category_id'    => $prayer->id,
                'name'           => 'Fajr',
                'slug'           => 'fajr',
                'fragrance_family' => 'Woody Musky',
                'description'    => 'Wewangian pagi yang bersih dan menenangkan, terinspirasi dari keheningan waktu fajar. Sebuah aroma yang membuka hari dengan kejernihan pikiran.',
                'philosophy'     => 'Setiap fajar adalah kesempatan baru dari Allah. Mulailah hari dengan wewangian yang membawa ketenangan dan niat yang tulus.',
                'price'          => 185000,
                'notes_top'      => 'Bergamot, Lemon',
                'notes_mid'      => 'Lavender, Cedar',
                'notes_base'     => 'Musk, Sandalwood',
                'occasions'      => json_encode(['Sholat Subuh', 'Pagi Hari', 'Meditasi', 'Sehari-hari']),
                'gradient_class' => 'from-slate-800 to-blue-900',
                'status'         => 'active',
            ],
            [
                'category_id'    => $prayer->id,
                'name'           => 'Dzuhr',
                'slug'           => 'dzuhr',
                'fragrance_family' => 'Fresh Citrus',
                'description'    => 'Segar dan cerah seperti energi siang hari. Dzuhr menghadirkan kesegaran yang membantu tetap fokus dan bersemangat.',
                'philosophy'     => 'Waktu Dzuhr adalah pengingat untuk berhenti sejenak, mensyukuri pagi, dan mengisi energi untuk sore hari.',
                'price'          => 185000,
                'notes_top'      => 'Grapefruit, Mint',
                'notes_mid'      => 'Green Tea, Jasmine',
                'notes_base'     => 'Amber, Vetiver',
                'occasions'      => json_encode(['Sholat Dzuhur', 'Kerja', 'Aktivitas Siang', 'Meeting']),
                'gradient_class' => 'from-emerald-700 to-green-900',
                'status'         => 'active',
            ],
            [
                'category_id'    => $prayer->id,
                'name'           => 'Ashr',
                'slug'           => 'ashr',
                'fragrance_family' => 'Warm Spicy',
                'description'    => 'Hangat dan penuh karakter di petang hari. Ashr membawa aroma kaya dengan nuansa rempah yang menghangatkan hati.',
                'philosophy'     => 'Sore hari mengajarkan kita bahwa waktu terus berjalan. Nikmati setiap momennya dengan penuh syukur.',
                'price'          => 185000,
                'notes_top'      => 'Cinnamon, Cardamom',
                'notes_mid'      => 'Rose, Amber',
                'notes_base'     => 'Oud, Patchouli',
                'occasions'      => json_encode(['Sholat Ashar', 'Sore Hari', 'Family Time', 'Casual']),
                'gradient_class' => 'from-amber-800 to-orange-900',
                'status'         => 'active',
            ],
            [
                'category_id'    => $prayer->id,
                'name'           => 'Mgrb',
                'slug'           => 'mgrb',
                'fragrance_family' => 'Oriental',
                'description'    => 'Misterius dan mendalam seperti senja yang berlalu. Mgrb hadir dengan paduan oriental yang elegan dan penuh makna.',
                'philosophy'     => 'Maghrib adalah waktu peralihan antara siang dan malam, antara kesibukan dan ketenangan jiwa.',
                'price'          => 185000,
                'notes_top'      => 'Saffron, Black Pepper',
                'notes_mid'      => 'Rose Oud, Incense',
                'notes_base'     => 'Oud, Amber, Musk',
                'occasions'      => json_encode(['Sholat Magrib', 'Malam', 'Acara Formal', 'Date Night']),
                'gradient_class' => 'from-purple-900 to-rose-900',
                'status'         => 'active',
            ],
            [
                'category_id'    => $prayer->id,
                'name'           => 'Isya',
                'slug'           => 'isya',
                'fragrance_family' => 'Oud Musky',
                'description'    => 'Tenang dan elegan di keheningan malam. Isya menghadirkan kedamaian oud yang dalam untuk menutup hari dengan bermakna.',
                'philosophy'     => 'Isya adalah penutup hari yang sempurna — pengingat bahwa setiap malam membawa kedamaian bagi jiwa yang bersyukur.',
                'price'          => 185000,
                'notes_top'      => 'Oud, Vetiver',
                'notes_mid'      => 'Sandalwood, Incense',
                'notes_base'     => 'Dark Musk, Amber',
                'occasions'      => json_encode(['Sholat Isya', 'Malam Hari', 'Tadarus', 'Relaksasi']),
                'gradient_class' => 'from-gray-900 to-slate-900',
                'status'         => 'active',
            ],
            // Signature
            [
                'category_id'    => $signature->id,
                'name'           => 'Him',
                'slug'           => 'him',
                'fragrance_family' => 'Fresh Aquatic',
                'description'    => 'Maskulin, segar, dan percaya diri. Him dirancang untuk pria modern yang menghargai kesederhanaan dengan keanggunan.',
                'philosophy'     => 'Sejati seorang pria bukan dari aromanya yang kuat, tapi dari karakternya yang menenangkan.',
                'price'          => 165000,
                'notes_top'      => 'Sea Breeze, Citrus',
                'notes_mid'      => 'Aquatic Musk, Cedar',
                'notes_base'     => 'Driftwood, Amber',
                'occasions'      => json_encode(['Sehari-hari', 'Kerja', 'Gym', 'Casual']),
                'gradient_class' => 'from-teal-800 to-emerald-900',
                'status'         => 'active',
            ],
            [
                'category_id'    => $signature->id,
                'name'           => 'Feels Like a Dream',
                'slug'           => 'feels-like-a-dream',
                'fragrance_family' => 'Floral Powdery',
                'description'    => 'Lembut dan romantis seperti mimpi indah. Sebuah wewangian feminin yang membawa keanggunan dalam setiap langkah.',
                'philosophy'     => 'Ada momen dalam hidup yang terasa seperti mimpi. Biarkan aroma ini menjadi pengingat bahwa keindahan itu nyata.',
                'price'          => 165000,
                'notes_top'      => 'Peony, Pink Pepper',
                'notes_mid'      => 'Rose, Magnolia',
                'notes_base'     => 'Musk, Vanilla',
                'occasions'      => json_encode(['Sehari-hari', 'Romantis', 'Date', 'Special Occasion']),
                'gradient_class' => 'from-pink-700 to-purple-800',
                'status'         => 'active',
            ],
            [
                'category_id'    => $signature->id,
                'name'           => 'Piece of Heaven',
                'slug'           => 'piece-of-heaven',
                'fragrance_family' => 'Sweet Vanilla',
                'description'    => 'Manis dan nyaman seperti sepotong surga yang selalu kamu rindukan. Wewangian yang menghangatkan hati.',
                'philosophy'     => 'Surga bukan hanya di akhirat, tapi juga dalam momen-momen kecil penuh syukur yang kita ciptakan setiap hari.',
                'price'          => 165000,
                'notes_top'      => 'Caramel, Almond',
                'notes_mid'      => 'Vanilla Bean, Jasmine',
                'notes_base'     => 'White Musk, Sandalwood',
                'occasions'      => json_encode(['Sehari-hari', 'Indoor', 'Santai', 'Musim Hujan']),
                'gradient_class' => 'from-amber-600 to-yellow-800',
                'status'         => 'active',
            ],
            [
                'category_id'    => $signature->id,
                'name'           => "Girl Don't Cry",
                'slug'           => 'girl-dont-cry',
                'fragrance_family' => 'Floral Fruity',
                'description'    => 'Kuat dan ekspresif, wewangian penuh perasaan untuk perempuan yang berani mengekspresikan dirinya.',
                'philosophy'     => 'Menangis itu manusiawi, tapi kamu terlalu kuat untuk larut. Bangkit, dan biarkan aromamu berbicara.',
                'price'          => 165000,
                'notes_top'      => 'Strawberry, Raspberry',
                'notes_mid'      => 'Rose, Peony',
                'notes_base'     => 'Musk, Amber',
                'occasions'      => json_encode(['Sehari-hari', 'Hangout', 'Party', 'Ekspresif']),
                'gradient_class' => 'from-rose-700 to-red-900',
                'status'         => 'active',
            ],
            [
                'category_id'    => $signature->id,
                'name'           => 'Dream Chaser',
                'slug'           => 'dream-chaser',
                'fragrance_family' => 'Fresh Woody',
                'description'    => 'Ambisius dan bersemangat, untuk mereka yang tak pernah berhenti mengejar mimpi dan merasakan hidup sepenuhnya.',
                'philosophy'     => 'Mereka yang mengejar mimpinya siang dan malam adalah mereka yang benar-benar merasakan hidupnya.',
                'price'          => 165000,
                'notes_top'      => 'Bergamot, Green Apple',
                'notes_mid'      => 'Cedar, Vetiver',
                'notes_base'     => 'Musk, Oakmoss',
                'occasions'      => json_encode(['Sehari-hari', 'Kerja', 'Gym', 'Motivasi']),
                'gradient_class' => 'from-cyan-800 to-blue-900',
                'status'         => 'active',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
