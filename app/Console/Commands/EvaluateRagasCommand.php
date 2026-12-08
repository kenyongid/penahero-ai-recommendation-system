<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Sleep;
use App\Services\chatbot\RagChatService;
use PhpParser\Builder\Function_;

class EvaluateRagasCommand extends Command
{
    protected $signature = 'ragas:evaluate
                        {--start=1 : Start dataset index}
                        {--end=50 : End dataset index}
                        {--resume : Resume from existing ragas_dataset.json}';

    protected $description = 'Generate dataset for RAGAS evaluation';

    public function __construct(
        private readonly RagChatService $ragChatService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $datasetPath = storage_path('app/ragas/dataset.json');
        $outputPath = storage_path('app/ragas/ragas_dataset.json');

        if (!File::exists($datasetPath)) {
            $this->error('Dataset tidak ditemukan.');

            return self::FAILURE;
        }

        $dataset = json_decode(File::get($datasetPath), true);

        $start = (int) $this->option('start');
        $end = (int) $this->option('end');

        $results = [];

        /*
        |--------------------------------------------------------------------------
        | Resume
        |--------------------------------------------------------------------------
        */

        if ($this->option('resume') && File::exists($outputPath)) {

            $results = json_decode(File::get($outputPath), true) ?? [];

            $lastId = collect($results)->max('id');

            if ($lastId) {
                $start = $lastId + 1;

                $this->info("Resume dari ID {$start}");
            }
        }

        foreach ($dataset as $item) {

            if ($item['id'] < $start || $item['id'] > $end) {
                continue;
            }

            $this->info("[{$item['id']}/{$end}] {$item['question']}");

            $response = null;

            $attempt = 0;
            $maxAttempt = 5;

            while ($attempt < $maxAttempt) {

                $attempt++;

                try {

                    $response = $this->ragChatService->ragPipeline(
                        contextQuery: $item['question'],
                        originalMessage: $item['question'],
                        pinnedProductId: null,
                        evaluationMode: true
                    );

                    break;

                } catch (\Throwable $e) {

                    $message = $e->getMessage();

                    if (str_contains($message, '"code": 429')) {

                        preg_match('/retryDelay"\s*:\s*"(\d+)s"/', $message, $match);

                        $wait = isset($match[1])
                            ? (int) $match[1] + 2
                            : 30;

                        $this->warn("429 Quota. Percobaan {$attempt}/{$maxAttempt}. Menunggu {$wait} detik...");

                        sleep($wait);

                        continue;
                    }

                    throw $e;
                }
            }

            if ($response === null) {

                $this->error("ID {$item['id']} gagal setelah {$maxAttempt} percobaan.");

                File::put(
                    $outputPath,
                    json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                );

                continue;

            }
            $results[] = [

                'id' => $item['id'],

                'category' => $item['category'],

                'question' => $item['question'],

                'ground_truth' => $item['ground_truth'],

                'answer' => $response['message'],

                'contexts' => $response['contexts'] ?? []

            ];

            /*
             * Simpan setiap selesai satu soal
             */

            File::put(
                $outputPath,
                json_encode(
                    $results,
                    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                )
            );

            sleep(15);
        }

        $this->info('');
        $this->info('===========================');
        $this->info('Evaluasi selesai.');
        $this->info($outputPath);
        $this->info('===========================');

        return self::SUCCESS;
    }
}
