<?php

namespace App\Services\chatbot;

class CandidateRankingService
{
    public function rank(
        array $metadatas,
        array $distances,
        array $preferences
    ): array {

        $rankedCandidates = [];

        foreach ($metadatas as $index => $metadata) {

            if (empty($metadata['product_id'])) {
                continue;
            }

            $score = 100 - (($distances[$index] ?? 1) * 100);

            /*
            |--------------------------------------------------------------------------
            | Gender
            |--------------------------------------------------------------------------
            */
            if (!empty($preferences['gender'])) {

                $gender = strtolower(trim($metadata['gender'] ?? ''));

                if ($preferences['gender'] === 'unisex') {

                    if ($gender === 'unisex') {

                        $score += 30;

                    } elseif ($gender === 'female' || $gender === 'male') {

                        $score += 5;
                    }

                } else {

                    if ($gender === strtolower($preferences['gender'])) {

                        $score += 30;

                    } elseif ($gender === 'unisex') {

                        $score += 15;

                    } else {

                        $score -= 50;
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Fragrance Family
            |--------------------------------------------------------------------------
            */
            if (
                !empty($preferences['family']) &&
                !empty($metadata['family']) &&
                stripos(
                    strtolower($metadata['family']),
                    strtolower($preferences['family'])
                ) !== false
            ) {
                $score += 20;
            }

            /*
            |--------------------------------------------------------------------------
            | Occasion
            |--------------------------------------------------------------------------
            */
            if (
                !empty($preferences['occasion']) &&
                !empty($metadata['occasion']) &&
                stripos(
                    strtolower($metadata['occasion']),
                    strtolower($preferences['occasion'])
                ) !== false
            ) {
                $score += 10;
            }

            /*
            |--------------------------------------------------------------------------
            | Category
            |--------------------------------------------------------------------------
            */
            if (
                !empty($preferences['category']) &&
                !empty($metadata['category']) &&
                stripos(
                    strtolower($metadata['category']),
                    strtolower($preferences['category'])
                ) !== false
            ) {
                $score += 5;
            }

            $rankedCandidates[] = [
                'product_id' => $metadata['product_id'],
                'score' => $score,
            ];
        }

        usort(
            $rankedCandidates,
            fn($a, $b) => $b['score'] <=> $a['score']
        );

        return collect($rankedCandidates)
            ->pluck('product_id')
            ->unique()
            ->values()
            ->toArray();
    }
}