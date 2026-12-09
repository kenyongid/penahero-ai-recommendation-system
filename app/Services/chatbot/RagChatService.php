<?php

namespace App\Services\chatbot;

use App\Models\ChatSession;
use App\Models\Product;
use App\Services\ChromaService;
use App\Services\GeminiChatService;
use App\Services\GeminiEmbeddingService;

class RagChatService
{

    private const CANDIDATE_TOP_K = 8;

    public function __construct(
        private readonly GeminiEmbeddingService $embedding,
        private readonly GeminiChatService $gemini,
        private readonly ChromaService $chroma,
        private readonly PenaPromptService $penaPromptService,
        private readonly RecommendationService $recommendationService,
        private readonly ConversationService $conversationService,
        private readonly PreferenceExtractorService $preferenceExtractorService,
        private readonly CandidateRankingService $candidateRankingService
    ) {
    }

    /**
     * 
     *
     * @return array{message: string, recommendations: array, next_step: int}
     */
    // START Pesan chatbot
    public function ragPipeline(string $contextQuery, string $originalMessage, ?int $pinnedProductId = null, bool $evaluationMode = false): array
    {

        if ($pinnedProductId) {

            return $this->answerPinnedProduct(
                $pinnedProductId,
                $originalMessage
            );

        }
        $mentionedProduct = Product::where('status', 'active')
            ->get()
            ->first(function ($product) use ($originalMessage) {

                $message = strtolower($originalMessage);

                return str_contains(
                    $message,
                    strtolower($product->name)
                ) ||
                    str_contains(
                        $message,
                        strtolower($product->slug)
                    );
            });

        if ($mentionedProduct) {

            $history = session(
                ConversationService::SESSION_KEY . '.history',
                []
            );

            $historyText = $this->conversationService
                ->formatHistoryForPrompt($history);

            $productContext = $this->penaPromptService
                ->buildSingleProductPrompt($mentionedProduct);

            $prompt = $this->penaPromptService
                ->buildProfessionalPrompt(
                    $contextQuery,
                    $productContext,
                    $historyText
                );
            $answer = $this->gemini->chat($prompt);

            if (
                str_contains(
                    strtolower($answer),
                    'belum menemukan produk tersebut'
                )
            ) {
                return [
                    'message' => $answer,
                    'recommendations' => $this->recommendationService
                        ->buildRecommendationCards(
                            [$mentionedProduct->id],
                            collect([
                                $mentionedProduct->id => $mentionedProduct
                            ]),
                            [0]
                        ),
                    'next_step' => 0,
                ];
            }
            $response = [
                'message' => $answer,
                'recommendations' => $this->recommendationService
                    ->buildRecommendationCards(
                        [$mentionedProduct->id],
                        collect([
                            $mentionedProduct->id => $mentionedProduct
                        ]),
                        [0]
                    ),
                'next_step' => 0,
            ];

            if ($evaluationMode) {
                $response['contexts'] = [
                    $productContext
                ];

                $response['retrieved_product_ids'] = [
                    $mentionedProduct->id
                ];
            }

            return $response;

        }
        $queryEmbedding = $this->embedding->embed($contextQuery);
        $collection = $this->chroma->getCollection();
        $preferences = $this->preferenceExtractorService->extract($contextQuery);

        $where = [];
        if (!empty($preferences['gender'])) {
            $where['gender'] = ['$in' => [$preferences['gender'], 'unisex']];
        }

        $result = $this->chroma->search(
            $collection['id'],
            $queryEmbedding,
            self::CANDIDATE_TOP_K,
            $where
        );

        $documents = $result['json']['documents'][0] ?? [];
        $metadatas = $result['json']['metadatas'][0] ?? [];
        $distances = $result['json']['distances'][0] ?? [];

        if (empty($documents) && !empty($where)) {

            $result = $this->chroma->search(
                $collection['id'],
                $queryEmbedding,
                self::CANDIDATE_TOP_K
            );

            $documents = $result['json']['documents'][0] ?? [];
            $metadatas = $result['json']['metadatas'][0] ?? [];
            $distances = $result['json']['distances'][0] ?? [];
        }

        if (empty($documents)) {
            return [
                'message' => "Hmm, saya belum menemukan parfum yang cocok dengan deskripsimu. 🤔\n\nBoleh ceritakan lebih detail? Misalnya aroma favorit, atau momen kapan akan digunakan?",
                'recommendations' => [],
                'next_step' => 0,
            ];
        }

        $candidateIds = collect($metadatas)->pluck('product_id')->all();

        $validCandidateIds = array_values(array_unique(array_filter($candidateIds)));

        if ($pinnedProductId && !in_array($pinnedProductId, $validCandidateIds)) {
            $validCandidateIds[] = $pinnedProductId;
        }

        $products = $this->fetchFilteredProducts($validCandidateIds, $preferences, $pinnedProductId);

        if ($products->isEmpty()) {

            $products = Product::with('category')
                ->whereIn('id', $validCandidateIds)
                ->where('status', 'active')
                ->get()
                ->keyBy('id');

        }

        if ($products->isEmpty()) {
            return [
                'message' => "Hmm, saya belum menemukan parfum yang cocok dengan deskripsimu. 🤔\n\nBoleh ceritakan lebih detail? Misalnya aroma favorit, atau momen kapan akan digunakan?",
                'recommendations' => [],
                'next_step' => 0,
            ];
        }
        $productIds = $this->candidateRankingService->rank($metadatas, $distances, $preferences);
        $productIds = array_values(array_filter($productIds, fn($id) => $id !== null && $products->has($id)));

        if ($pinnedProductId && $products->has($pinnedProductId) && !in_array($pinnedProductId, $productIds)) {
            array_unshift($productIds, $pinnedProductId);
        }
        $productIds = array_slice($productIds, 0, 2);

        if (empty($productIds)) {

            return [
                'message' => 'Maaf, saya belum menemukan parfum yang benar-benar sesuai dengan preferensimu.',
                'recommendations' => [],
                'next_step' => 0,
            ];
        }
        $productListForPrompt = $this->penaPromptService->buildProductListForPrompt($productIds, $products);

        $history = session(ConversationService::SESSION_KEY . '.history', []);
        $historyText = $this->conversationService->formatHistoryForPrompt($history);

        $prompt = $this->penaPromptService->buildProfessionalPrompt($contextQuery, $productListForPrompt, $historyText);

        $answer = $this->gemini->chat($prompt);
        if (str_contains(strtolower($answer), 'belum menemukan produk tersebut')) {

            return [
                'message' => $answer,
                'recommendations' => [],
                'next_step' => 0,
            ];
        }

        $recommendations =
            $this->recommendationService
                ->buildRecommendationCards(
                    $productIds,
                    $products,
                    $distances
                );
        $response = [
            'message' => $answer,
            'recommendations' => $recommendations,
            'next_step' => 0,
        ];
        if ($evaluationMode) {
            $response['contexts'] = $documents;
            $response['retrieved_product_ids'] = $productIds;
        }

        return $response;
    }
    // END Pesan chatbot

    // START Filter kandidat parfum
    private function fetchFilteredProducts(array $candidateIds, array $preferences, ?int $pinnedProductId = null)
    {
        if (empty($candidateIds)) {
            return collect();
        }

        $query = Product::with('category')
            ->whereIn('id', $candidateIds)
            ->where('status', 'active');

        if (!empty($preferences['family'])) {
            $query->where(function ($q) use ($preferences, $pinnedProductId) {
                $q->where('fragrance_family', 'LIKE', "%{$preferences['family']}%");

                if ($pinnedProductId) {
                    $q->orWhere('id', $pinnedProductId);
                }
            });
        }

        return $query->get()->keyBy('id');
    }
    // END Filter kandidat parfum
    // START Jawaban untuk parfum tertentu
    public function answerPinnedProduct(
        int $productId,
        string $question
    ): array {

        $product = Product::with('category')
            ->find($productId);

        if (!$product) {
            return [
                'message' => 'Maaf, produk tidak ditemukan.',
                'recommendations' => [],
                'next_step' => 0,
            ];
        }

        $history = session(
            ConversationService::SESSION_KEY . '.history',
            []
        );

        $historyText = $this->conversationService
            ->formatHistoryForPrompt($history);

        $productContext = $this->penaPromptService->buildSingleProductPrompt($product);

        $prompt = $this->penaPromptService
            ->buildProfessionalPrompt(
                $question,
                $productContext,
                $historyText
            );

        $answer = $this->gemini->chat($prompt);
        if (
            str_contains(
                strtolower($answer),
                'belum menemukan produk tersebut'
            )
        ) {
            return [
                'message' => $answer,
                'recommendations' => [],
                'next_step' => 0,
            ];
        }
        return [
            'message' => $answer,

            'recommendations' =>

                $this->recommendationService
                    ->buildRecommendationCards(
                        [$product->id],
                        collect([$product->id => $product]),
                        [1]
                    ),

            'next_step' => 0

        ];
    }
    // END Jawaban untuk parfum tertentu
}
