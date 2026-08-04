<?php

namespace App\Services\chatbot;

use App\Models\ChatSession;
use App\Models\Product;
use App\Services\ChromaService;
use App\Services\Chatbot\ConversationService;
use App\Services\GeminiChatService;
use App\Services\GeminiEmbeddingService;
use App\Services\Chatbot\PenaPromptService;
use App\Services\Chatbot\RecommendationService;
use App\Services\Chatbot\PreferenceExtractorService;
use App\Services\Chatbot\CandidateRankingService;
use Illuminate\Support\Facades\Log;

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
            Log::info('CHATBOT DEBUG', [
                'original' => $originalMessage,
                'contextQuery' => $contextQuery,
                'mentionedProduct' => $mentionedProduct->name,
            ]);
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
        Log::info('Context Query', [
            'contextQuery' => $contextQuery,
        ]);
        $queryEmbedding = $this->embedding->embed($contextQuery);
        $collection = $this->chroma->getCollection();
        $preferences = $this->preferenceExtractorService->extract($contextQuery);
        Log::info('Extracted Preferences', [
            'preferences' => $preferences,
        ]);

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
        Log::info('Chroma Metadata', [
            'preferences' => $preferences,
            'where' => $where,
            'metadatas' => $metadatas,
        ]);
        $distances = $result['json']['distances'][0] ?? [];



        if (empty($documents) && !empty($where)) {
            Log::info('Pencarian dengan filter gender kosong, mencoba ulang tanpa filter.', [
                'query' => $contextQuery,
                'where' => $where,
            ]);

            $result = $this->chroma->search(
                $collection['id'],
                $queryEmbedding,
                self::CANDIDATE_TOP_K
            );

            $documents = $result['json']['documents'][0] ?? [];
            $metadatas = $result['json']['metadatas'][0] ?? [];
            $distances = $result['json']['distances'][0] ?? [];
        }

        Log::info('Chroma Result', [
            'query' => $originalMessage,
            'documents' => $documents,
            'distances' => $distances,
            'where' => $where,
        ]);

        if (empty($documents)) {
            return [
                'message' => "Hmm, saya belum menemukan parfum yang cocok dengan deskripsimu. 🤔\n\nBoleh ceritakan lebih detail? Misalnya aroma favorit, atau momen kapan akan digunakan?",
                'recommendations' => [],
                'next_step' => 0,
            ];
        }

        $candidateIds = collect($metadatas)->pluck('product_id')->all();

        if (empty(array_filter($candidateIds))) {
            Log::warning('Metadata Chroma tidak mengandung product_id yang valid — cek script embedding.', [
                'metadatas' => $metadatas,
            ]);
        }

        $validCandidateIds = array_values(array_unique(array_filter($candidateIds)));

        if ($pinnedProductId && !in_array($pinnedProductId, $validCandidateIds)) {
            $validCandidateIds[] = $pinnedProductId;
        }

        $products = $this->fetchFilteredProducts($validCandidateIds, $preferences, $pinnedProductId);

        if ($products->isEmpty()) {
            Log::info('Filter family membuat hasil kosong, mencoba ulang tanpa filter family.', [
                'preferences' => $preferences,
            ]);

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

        Log::info('Candidate IDs', $candidateIds);

        Log::info('Valid Candidate IDs', $validCandidateIds);

        Log::info('Final Product IDs', $productIds);

        Log::info('Product List For Prompt', [
            'productList' => $productListForPrompt
        ]);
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
        Log::info('=== RAG DEBUG ===', [
            'question' => $contextQuery,
            'evaluationMode' => $evaluationMode,
            'documents_count' => count($documents),
            'documents' => $documents,
            'product_ids' => $productIds,
        ]);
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
}
