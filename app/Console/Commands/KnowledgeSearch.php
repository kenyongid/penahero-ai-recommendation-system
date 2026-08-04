<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\GeminiEmbeddingService;
use App\Services\ChromaService;

class KnowledgeSearch extends Command
{
    protected $signature = 'knowledge:search';

    protected $description = 'Test retrieval';

    public function handle(
        GeminiEmbeddingService $gemini,
        ChromaService $chroma
    ) {
        $query = $this->ask('Masukkan pertanyaan');

        $embedding = $gemini->embed($query);

        $collection = $chroma->getCollection();

        $result = $chroma->search(
            $collection['id'],
            $embedding,
            5,
            [
                "gender" => [
                    '$in' => ['female', 'unisex']
                ]
            ]
        );

        dd($result);
    }
}