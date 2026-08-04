<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ChromaService
{
    protected $host = 'http://localhost:8001';

    protected $tenant = 'default_tenant';

    protected $database = 'default_database';

    public function search($collectionId, $queryEmbedding, $topK = 5, array $where = [])
    {
        $payload = [

            "query_embeddings" => [
                $queryEmbedding
            ],

            "n_results" => $topK,

        ];

        if (!empty($where)) {

            $payload["where"] = $where;

        }

        $response = Http::post(

            "{$this->host}/api/v2/tenants/{$this->tenant}/databases/{$this->database}/collections/{$collectionId}/query",

            $payload

        );

        return [
            'status' => $response->status(),
            'body' => $response->body(),
            'json' => $response->json(),
        ];
    }
    public function createCollection()
    {
        $response = Http::post(
            "{$this->host}/api/v2/tenants/{$this->tenant}/databases/{$this->database}/collections",
            [
                "name" => "penahero",
                "metadata" => [
                    "hnsw:space" => "cosine"
                ]
            ]
        );

        return $response->json();
    }
    public function getCollection()
    {
        $response = Http::get(
            "{$this->host}/api/v2/tenants/{$this->tenant}/databases/{$this->database}/collections/penahero"
        );

        return $response->json();
    }
    public function addEmbedding(
        $collectionId,
        $id,
        $embedding,
        $document,
        $metadata = []
    ) {
        $response = Http::post(

            "{$this->host}/api/v2/tenants/{$this->tenant}/databases/{$this->database}/collections/{$collectionId}/add",

            [

                "ids" => [
                    (string) $id
                ],

                "embeddings" => [
                    $embedding
                ],

                "documents" => [
                    $document
                ],

                "metadatas" => [
                    $metadata
                ]

            ]

        );

        return [
            'status' => $response->status(),
            'body' => $response->body(),
            'json' => $response->json(),
        ];
    }
    public function deleteCollection($collectionName)
    {
        $response = Http::delete(

            "{$this->host}/api/v2/tenants/{$this->tenant}/databases/{$this->database}/collections/{$collectionName}"

        );

        return [
            'status' => $response->status(),
            'body' => $response->body(),
            'json' => $response->json(),
        ];
    }

    public function listCollections()
    {
        $response = Http::get(

            "{$this->host}/api/v2/tenants/{$this->tenant}/databases/{$this->database}/collections"
        );

        return [
            'status' => $response->status(),
            'body' => $response->body(),
            'json' => $response->json(),
        ];
    }

}