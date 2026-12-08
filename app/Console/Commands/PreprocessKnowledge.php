<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PreprocessKnowledge extends Command
{
    protected $signature = 'knowledge:preprocess';

    protected $description = 'Preprocess Knowledge Base';

    private function normalizeGender(string $gender): string
    {
        $gender = strtolower(trim($gender));

        $gender = rtrim($gender, '.');

        return match ($gender) {
            'male', 'man', 'men', 'pria', 'laki-laki' => 'male',
            'female', 'woman', 'women', 'wanita', 'perempuan' => 'female',
            'unisex' => 'unisex',
            default => $gender,
        };
    }
    // START Persiapan data pengetahuan
    public function handle()
    {
        $path = storage_path('app/knowledge_base.json');

        if (!file_exists($path)) {
            $this->error('knowledge_base.json tidak ditemukan');
            return;
        }

        $json = json_decode(file_get_contents($path), true);

        foreach ($json as $product) {

            $document = "
            Nama Parfum:
            {$product['name']}

            Kategori:
            {$product['category']}

            Target Gender:
            {$product['gender']}

            Fragrance Family:
            {$product['fragrance_family']}

            Karakter Aroma:
            " . implode(', ', $product['aroma_character']) . "

            Sillage:
            {$product['sillage']}

            Longevity:
            {$product['longevity']}

            Projection:
            {$product['projection']}

            Top Notes:
            " . implode(', ', $product['top_notes']) . "

            Middle Notes:
            " . implode(', ', $product['middle_notes']) . "

            Base Notes:
            " . implode(', ', $product['base_notes']) . "

            Cocok Untuk:
            " . implode(', ', $product['recommended_for']) . "

            Filosofi:
            {$product['philosophy']}

            ";

            $chunks[] = [

                'chunk_id' => $product['id'],

                'product_id' => $product['id'],

                'name' => $product['name'],

                'category' => $product['category'],

                'gender' => $this->normalizeGender($product['gender']),

                'fragrance_family' => $product['fragrance_family'],

                'recommended_for' => $product['recommended_for'],

                'document' => $document,

            ];

        }

        file_put_contents(

            storage_path('app/chunks.json'),

            json_encode($chunks, JSON_PRETTY_PRINT)

        );

        $this->info("================================");

        $this->info("Total Product : " . count($json));

        $this->info("Preprocessing Success");
    }
    // END Persiapan data pengetahuan

}