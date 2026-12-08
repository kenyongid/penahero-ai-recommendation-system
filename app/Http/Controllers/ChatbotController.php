<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Services\GeminiEmbeddingService;
use App\Services\GeminiChatService;
use App\Services\ChromaService;
use App\Services\chatbot\ClarificationService;
use App\Services\chatbot\RagChatService;
use App\Services\chatbot\IntentService;
use App\Services\chatbot\ConversationService;
use App\Services\chatbot\RecommendationService;
use App\Services\chatbot\PenaPromptService;
use App\Services\chatbot\DomainService;


class ChatbotController extends Controller
{
    private GeminiEmbeddingService $embedding;
    private GeminiChatService $gemini;
    private ChromaService $chroma;
    private IntentService $intent;
    private ClarificationService $clarification;
    private RagChatService $rag;
    private ConversationService $conversation;
    private RecommendationService $recommendation;
    private PenaPromptService $penaPromptService;
    private DomainService $domainService;


    public function __construct(
        GeminiEmbeddingService $embedding,
        GeminiChatService $gemini,
        ChromaService $chroma,
        IntentService $intentService,
        ClarificationService $clarificationService,
        RagChatService $ragService,
        ConversationService $conversationService,
        RecommendationService $recommendationService,
        PenaPromptService $penaPromptService
        ,
        DomainService $domainService

    ) {
        $this->embedding = $embedding;
        $this->gemini = $gemini;
        $this->chroma = $chroma;
        $this->intent = $intentService;
        $this->clarification = $clarificationService;
        $this->rag = $ragService;
        $this->conversation = $conversationService;
        $this->recommendation = $recommendationService;
        $this->penaPromptService = $penaPromptService;
        $this->domainService = $domainService;
    }

    public function index()
    {
        return view('chatbot');
    }

    public function clear(Request $request)
    {
        $request->session()->forget(ConversationService::SESSION_KEY);

        return response()->noContent();
    }

    public function message(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'product_slug' => 'nullable|string',
        ]);

        $originalMessage = $request->input('message');
        $productSlug = $request->input('product_slug');

        try {

            if ($originalMessage === '__product_intro__' && $productSlug) {
                $intro = $this->handleProductIntro($productSlug);
                $this->conversation->saveHistory('(membuka chat dari halaman produk)', $intro['message']);
                $this->conversation->saveToDB('(membuka chat dari halaman produk)', $intro['message'], []);
                return response()->json($intro);
            }

            if ($this->domainService->isOutOfDomain($originalMessage)) {
                return response()->json([
                    'message' =>
                        "Afwan, saya hanya dapat membantu konsultasi mengenai parfum dan produk Penahero.\n\nSilakan tanyakan mengenai rekomendasi parfum, karakter aroma, notes parfum, atau produk Penahero. InsyaAllah saya siap membantu.",
                    'recommendations' => [],
                    'next_step' => 0,
                ]);

            }

            $intent = $this->intent->detect($originalMessage);

            if ($intent !== 'consultation') {
                $res = $this->intent->handleSpecialIntent($intent, $originalMessage);
                $this->conversation->saveHistory($originalMessage, $res['message']);
                $this->conversation->saveToDB($originalMessage, $res['message'], []);
                return response()->json($res);
            }
            $pinnedProductId = $this->resolvePinnedProductId($productSlug);
            $history = session(ConversationService::SESSION_KEY . '.history', []);

            if (!$pinnedProductId && $this->clarification->needsClarification($originalMessage, $history)) {
                $clarify = $this->clarification->generateClarifyingQuestion($originalMessage, $history);
                $this->conversation->saveHistory($originalMessage, $clarify);
                $this->conversation->saveToDB($originalMessage, $clarify, []);
                return response()->json([
                    'message' => $clarify,
                    'recommendations' => [],
                    'next_step' => 0,
                    'type' => 'clarification',
                ]);
            }

            $contextualQuery = $this->conversation->history($originalMessage, $history);

            $mentionedProduct = Product::where('status', 'active')
                ->get()
                ->first(function ($product) use ($originalMessage) {

                    return str_contains(
                        strtolower($originalMessage),
                        strtolower($product->name)
                    ) || str_contains(
                        strtolower($originalMessage),
                        strtolower($product->slug)
                    );

                });

            if ($mentionedProduct) {
                Log::info('Mentioned Product', [
                    'message' => $originalMessage,
                    'product' => $mentionedProduct?->name,
                ]);
                session([
                    ConversationService::SESSION_KEY . '.active_product_id'
                    => $mentionedProduct->id
                ]);

                $response = $this->rag->answerPinnedProduct(
                    $mentionedProduct->id,
                    $originalMessage
                );

                $this->conversation->saveHistory(
                    $originalMessage,
                    $response['message']
                );

                $this->conversation->saveToDB(
                    $originalMessage,
                    $response['message'],
                    $response['recommendations']
                );

                return response()->json($response);
            }

            if ($this->isGeneralConsultation($originalMessage)) {

                session()->forget(
                    ConversationService::SESSION_KEY . '.active_product_id'
                );

                $pinnedProductId = null;
            }

            $response = $this->rag->ragPipeline($contextualQuery, $originalMessage, $pinnedProductId);


            $this->conversation->saveHistory($originalMessage, $response['message']);
            $this->conversation->saveToDB($originalMessage, $response['message'], $response['recommendations']);

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('Penahero Chatbot Error: ' . $e->getMessage(), [
                'message' => $originalMessage,
                'trace' => $e->getTraceAsString(),
            ]);

            if (in_array($e->getCode(), [401, 403], true)) {
                return response()->json([
                    'message' => 'Afwan, Pena belum bisa menjawab karena akses ke layanan AI belum aktif.',
                    'recommendations' => [],
                    'next_step' => 0,
                    'error' => true,
                ]);
            }

            if ($this->isRateLimitError($e)) {
                return response()->json([
                    'message' => 'Afwan, Pena lagi kebanjiran permintaan! 🙏 Ini bukan soal produknya, tapi jatah harian AI kita lagi penuh. Afwan  Coba lagi beberapa saat lagi jazakumullah khairan.',
                    'recommendations' => [],
                    'next_step' => 0,
                    'error' => true,
                ]);
            }

            return response()->json([
                'message' =>
                    'Afwan, Pena belum bisa memproses pesanmu saat ini. Silakan coba lagi sebentar.',
                'recommendations' => [],
                'next_step' => 0,
                'error' => true,
            ]);
        }
    }

    private function isRateLimitError(\Exception $e): bool
    {
        $message = strtolower($e->getMessage());

        return
            str_contains($message, '429') ||
            str_contains($message, '503') ||
            str_contains($message, 'resource_exhausted') ||
            str_contains($message, 'quota exceeded') ||
            str_contains($message, 'unavailable') ||
            str_contains($message, 'high demand');

    }


    private function handleProductIntro(string $slug): array
    {
        $product = Product::where('slug', $slug)->where('status', 'active')->first();

        if (!$product) {
            Log::warning('Product intro: slug tidak ditemukan atau tidak aktif.', ['slug' => $slug]);

            return [
                'message' => 'Aku lihat kamu tertarik dengan salah satu parfum kita! Parfum ini cocok untuk kamu sendiri atau sebagai hadiah?',
                'recommendations' => [],
                'chips' => ['Untuk Saya', 'Sebagai Hadiah'],
                'next_step' => 1,
            ];
        }


        session([ConversationService::SESSION_KEY . '.active_product_id' => $product->id]);

        $message = "Assalamu’alaikum! 👋 Aku Pena. Kamu tertarik dengan {$product->name}! 🌿\n\n"
            . "Parfum ini masuk kategori {$product->fragrance_family}, salah satu favorit karena karakter aromanya yang khas. "
            . "Rencananya buat kamu sendiri, atau mau dijadiin hadiah untuk seseorang?";

        return [
            'message' => $message,
            'recommendations' => [],
            'chips' => ['Untuk Saya', 'Sebagai Hadiah', 'Ceritain lebih detail'],
            'next_step' => 1,
        ];
    }

    private function isGiftIntent(string $message): bool
    {
        return (bool) preg_match('/^(sebagai\s+)?hadiah$|^untuk\s+hadiah$/i', trim($message));
    }

    private function handleGiftIntent(int $pinnedProductId): array
    {
        $product = Product::find($pinnedProductId);
        $name = $product->name ?? 'parfum ini';

        return [
            'message' => "Wah, mau kasih {$name} sebagai hadiah — manis banget! 🎁\n\n"
                . "Boleh cerita sedikit, hadiahnya ini buat siapa, dan penerimanya biasanya suka aroma yang seperti apa? "
                . "Biar aku bisa pastiin {$name} ini pas, atau kasih alternatif lain yang lebih cocok.",
            'recommendations' => [],
            'chips' => ['Untuk Pasangan', 'Untuk Sahabat', 'Untuk Keluarga'],
            'next_step' => 2,
        ];
    }


    private function resolvePinnedProductId(?string $slug): ?int
    {
        if ($slug) {
            $product = Product::where('slug', $slug)->where('status', 'active')->first();

            if ($product) {
                session([ConversationService::SESSION_KEY . '.active_product_id' => $product->id]);
                return $product->id;
            }
        }

        return session(ConversationService::SESSION_KEY . '.active_product_id');
    }
    private function isGeneralConsultation(string $message): bool
    {
        return preg_match(
            '/parfum|rekomendasi|cari|carikan|fresh|woody|floral|oriental|citrus|oud|musk|vanilla|pria|wanita|cowok|cewek|harian|kantor|kuliah|malam|siang/i',
            strtolower($message)
        );
    }

}
