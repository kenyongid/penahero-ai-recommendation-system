<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductEditorialSeeder extends Seeder
{
    public function run(): void
    {
        $editorial = [
            'fajr' => [
                35,
                'Bergamot dan lemon membuka aroma yang cerah. Lavender dan cedar melembutkan kesegaran itu, lalu musk dan sandalwood memberi akhir yang tenang.',
                'Fajr terinspirasi dari hening sebelum hari dimulai. Ia mengingatkan kita untuk memulai dengan niat yang jernih, bahkan ketika hari sudah menunggu di balik pintu.',
                ['Menjelang Subuh', 'Rutinitas pagi', 'Kerja harian'],
            ],
            'dzuhr' => [
                35,
                'Bukaan grapefruit dan mint terasa segar. Green tea dan jasmine melembutkan bagian tengah, sementara amber dan vetiver meninggalkan kesan hangat dan rapi.',
                'Dzuhr mengambil makna dari jeda di tengah kesibukan. Sedikit ruang untuk bernapas dan menata niat bisa mengubah cara kita melanjutkan hari.',
                ['Jeda tengah hari', 'Hari kerja', 'Pertemuan siang'],
            ],
            'ashr' => [
                35,
                'Kayu manis dan kapulaga membuka aroma dengan kehangatan rempah. Rose dan amber mengisi bagian tengah, disusul kedalaman oud dan patchouli.',
                'Ashr menangkap peralihan ketika cahaya sore mulai mereda. Karakternya yang hangat mengajak kita menghargai waktu yang masih tersisa.',
                ['Sore hari', 'Silaturahmi', 'Makan malam santai'],
            ],
            'mgrb' => [
                35,
                'Saffron dan lada hitam membuka aroma yang hangat. Rose oud dan incense memperdalamnya, lalu oud, amber, dan musk memberi akhir yang lembut dan berlapis.',
                'Mgrb terinspirasi dari senja yang beralih menuju malam. Kehangatannya mengingatkan pada momen pulang dan menyambut orang yang kita sayangi.',
                ['Selepas Magrib', 'Makan malam keluarga', 'Acara malam'],
            ],
            'isya' => [
                35,
                'Oud dan vetiver membuka aroma yang bernuansa kayu. Sandalwood dan incense memberi lapisan hangat, dengan dark musk dan amber di bagian dasar.',
                'Isya mengambil suasana malam yang tenang. Saat kegiatan selesai, ada ruang untuk merenung dan mengakhiri hari dengan rasa syukur.',
                ['Selepas Isya', 'Refleksi malam', 'Pertemuan intimate'],
            ],
            'him' => [
                35,
                'Kesan angin laut dan citrus membuka aroma yang bersih. Aquatic musk dan cedar memberi struktur, lalu driftwood dan amber menutupnya dengan aksen kayu hangat.',
                'HIM menafsirkan percaya diri sebagai sikap yang tenang. Karakternya hadir dengan jelas dan tetap memberi ruang bagi orang di sekitarnya.',
                ['Kerja harian', 'Pertemuan kasual', 'Akhir pekan'],
            ],
            'feels-like-a-dream' => [
                35,
                'Peony dan pink pepper membuka kesan floral dengan sentuhan rempah. Rose dan magnolia membentuk inti, sementara musk dan vanilla melembutkan bagian akhir.',
                'Feels Like a Dream mengingatkan pada momen sederhana yang terus terbayang. Kelembutan aromanya membawa kesan hangat tanpa terasa berlebihan.',
                ['Brunch', 'Kencan santai', 'Perayaan siang'],
            ],
            'a-piece-of-heaven' => [
                35,
                'Caramel dan almond membuka aroma manis dan hangat. Vanilla bean dan jasmine menambah kelembutan, lalu white musk dan sandalwood memberi akhir yang halus.',
                'A Piece of Heaven terinspirasi dari rasa nyaman yang muncul saat kita kembali ke tempat akrab. Rasa itu bisa ditemukan dalam hal kecil yang kita jalani setiap hari.',
                ['Sore santai', 'Waktu bersama keluarga', 'Makan malam kasual'],
            ],
            'angels-wings' => [
                50,
                'Almond dan saffron membuka aroma lembut dengan aksen rempah. Jasmine dan Egyptian cedar memberi karakter di inti, dengan musk dan amberwood sebagai penutup.',
                'Angels Wings menafsirkan kelembutan sebagai cara untuk tetap hadir dengan percaya diri. Perpaduan floral dan kayu memberi bobot pada kesan ringan itu.',
                ['Undangan siang', 'Pertemuan keluarga', 'Kencan sore'],
            ],
            'shock-everyone' => [
                30,
                'Tonka, patchouli, dan moss memberi pembuka yang berkarakter. Geranium dan basil membawa kesan hijau, diikuti kapulaga dan blood orange di dasar.',
                'Shock Everyone terinspirasi dari keberanian meninggalkan kesan pertama. Susunan aromanya mempertemukan sisi hijau, rempah, dan citrus dalam satu karakter.',
                ['Acara kreatif', 'Pertemuan malam', 'Akhir pekan'],
            ],
            'limes-spring' => [
                30,
                'Bergamot, grapefruit, dan jeruk memberi pembuka citrus yang cemerlang. Mint, pine, dan oak moss menambah kesan hijau, didasari musk, leather, dan tonka bean.',
                'Limes Spring menangkap semangat memulai lagi. Kesegaran citrusnya menemani hari ketika kita ingin bergerak lebih ringan dan mencoba sesuatu yang baru.',
                ['Aktivitas luar ruang', 'Akhir pekan', 'Hari yang hangat'],
            ],
            'history' => [
                30,
                'Grapefruit, bergamot, dan jahe membuka aroma citrus dengan kehangatan rempah. Nutmeg dan juniper memberi karakter, disusul vetiver, musk, dan patchouli.',
                'History terinspirasi dari kenangan yang makin jelas ketika kita kembali mengingatnya. Kesegaran awalnya perlahan memberi ruang pada karakter kayu dan rempah.',
                ['Rapat siang', 'Acara semi-formal', 'Perjalanan'],
            ],
            'blvr' => [
                35,
                'Bergamot, kopi, dan orange blossom membuka rangkaian aroma. Almond, patchouli, jasmine, dan blackcurrant memberi kontras manis dan hangat, diikuti vanilla, musk, dan amber.',
                'BLVR mengambil gagasan bahwa karakter yang kuat bisa tumbuh dari unsur yang berbeda. Kesan kopi dan citrus memberi dua sisi yang saling melengkapi.',
                ['Waktu di kafe', 'Makan malam', 'Pertemuan kreatif'],
            ],
            'memory' => [
                35,
                'Nuansa laut, bergamot, dan green mandarin membangun pembuka yang lapang. Rosemary, cypress, dan lavender menambah kesan aromatik, sementara patchouli dan amber menjadi dasar.',
                'Memory terinspirasi dari perjalanan yang kembali teringat lewat satu aroma. Kesegarannya membawa kesan udara terbuka, dengan dasar yang terasa akrab.',
                ['Perjalanan', 'Akhir pekan', 'Jalan sore'],
            ],
            'coldgaze' => [
                35,
                'Petitgrain, mandarin, dan rempah membuka aroma dengan ketegasan citrus. Amber, clary sage, dan nuansa laut membentuk inti, disusul incense, guaiac wood, dan musk.',
                'Coldgaze terinspirasi dari ketenangan saat menghadapi situasi yang menuntut fokus. Ia memadukan kesegaran yang jernih dengan lapisan kayu yang mantap.',
                ['Rapat dan presentasi', 'Perjalanan kota', 'Pertemuan malam'],
            ],
            'know-your-place' => [
                30,
                'Lavender, basil, dan green notes membuka aroma herbal. Tobacco, madu, dan maple memberi inti yang hangat, dengan sandalwood, cypress, dan musk di dasar.',
                'Know Your Place berbicara tentang mengenal pijakan sendiri. Kehangatan madu dan tobacco bertemu karakter kayu untuk menggambarkan sikap yang teguh dan terbuka.',
                ['Undangan malam', 'Acara formal', 'Makan malam'],
            ],
            'dream-chaser' => [
                30,
                'Kumquat dan lavender membuka aroma dengan kesegaran lembut. Peony dan nuansa floral memberi inti yang ringan, lalu aksen aquatic melengkapi profilnya.',
                'Dream Chaser terinspirasi dari ambisi yang dijalani dengan sabar. Kesegarannya menemani langkah kecil yang kita ulangi sampai sebuah tujuan terasa dekat.',
                ['Hari kerja', 'Jalan sore', 'Pertemuan kasual'],
            ],
        ];

        DB::transaction(function () use ($editorial) {
            $products = Product::whereIn('slug', array_keys($editorial))->get();
            foreach ($products as $product) {
                [$volume, $description, $philosophy, $occasions] = $editorial[$product->slug];
                $product->update([
                    'description' => "Extrait de Parfum · {$volume} ml\n\n{$description}",
                    'philosophy' => $philosophy,
                    'occasions' => $occasions,
                ]);
            }
        });
    }
}

