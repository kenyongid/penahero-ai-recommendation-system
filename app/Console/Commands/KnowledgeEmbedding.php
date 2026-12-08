<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\GeminiEmbeddingService;
use App\Services\ChromaService;

class KnowledgeEmbedding extends Command
{

    protected $signature = 'knowledge:embedding';

    protected $description = 'Generate embedding and save to ChromaDB';

    // START Pengisian embedding
    public function handle(
        GeminiEmbeddingService $gemini,
        ChromaService $chroma
    ) {

        $chunks = json_decode(
            file_get_contents(storage_path('app/chunks.json')),
            true
        );

        $collection = $chroma->getCollection();

        $collectionId = $collection['id'];

        foreach ($chunks as $chunk) {
            $this->info("Embedding : " . $chunk['product_id']);

            $embedding = $gemini->embed(
                $chunk['document']
            );

            $result = $chroma->addEmbedding(
                $collectionId,
                $chunk['chunk_id'],
                $embedding,
                $chunk['document'],
                [
                    "product_id" => $chunk['product_id'],
                    "name" => $chunk['name'],
                    "gender" => $chunk['gender'],
                    "family" => $chunk['fragrance_family'],
                    "occasion" => implode(',', $chunk['recommended_for']),
                    "category" => $chunk['category'],
                ]
            );

            $this->info("Stored : " . $chunk['product_id']);




        }

        $this->info("====================");

        $this->info("Embedding Success");

    }
    // END Pengisian embedding

}