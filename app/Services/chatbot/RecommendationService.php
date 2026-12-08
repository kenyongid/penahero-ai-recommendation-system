<?php

namespace App\Services\chatbot;

use App\Models\Product;

class RecommendationService
{

    // START Kartu rekomendasi parfum
    public function buildRecommendationCards(
        array $productIds,
        $products,
        array $distances
    ): array {
        $cards = [];

        foreach ($productIds as $index => $id) {
            if (!$products->has($id))
                continue;

            $p = $products->get($id);
            $score = isset($distances[$index]) ? round(1 - $distances[$index], 3) : null;

            $cards[] = [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'image' => $this->resolveImageUrl($p),
                'gradient_class' => $p->gradient_class ?? 'from-emerald-800 to-green-900',
                'fragrance_family' => $p->fragrance_family,
                'category' => optional($p->category)->name,
                'url' => route('product.show', $p->slug),
                'score' => $score,
                'reason' => $this->getReasonByFamily($p->fragrance_family),
            ];
        }

        return $cards;
    }

    public function resolveImageUrl($product): ?string
    {
        // Prioritas 1: gambar dari storage (upload admin)
        if (!empty($product->image)) {
            return asset('storage/' . ltrim($product->image, '/'));
        }

        // Prioritas 2: public/images/products/{slug}.png
        if (file_exists(public_path('images/products/' . $product->slug . '.png'))) {
            return asset('images/products/' . $product->slug . '.png');
        }

        // Prioritas 3: public/images/products/{slug}.jpg
        if (file_exists(public_path('images/products/' . $product->slug . '.jpg'))) {
            return asset('images/products/' . $product->slug . '.jpg');
        }

        // Tidak ada gambar — frontend pakai gradient fallback
        return null;
    }

    public function getReasonByFamily(string $family): string
    {
        return [
            'Fresh Aquatic' => 'Segar & cocok untuk aktivitas harian',
            'Fresh Citrus' => 'Energi citrus yang menyegarkan',
            'Fresh Woody' => 'Segar dengan sentuhan kayu natural',
            'Floral Powdery' => 'Lembut, feminin, cocok untuk momen spesial',
            'Floral Fruity' => 'Manis fruity yang ceria dan ekspresif',
            'Sweet Vanilla' => 'Hangat dan nyaman seperti pelukan',
            'Woody Musky' => 'Tenang & elegan untuk momen ibadah',
            'Warm Spicy' => 'Hangat penuh karakter, berkesan kuat',
            'Oriental' => 'Misterius & elegan untuk malam hari',
            'Oud Musky' => 'Premium & berkelas, aura ketenangan',
        ][$family] ?? 'Sesuai dengan preferensi aromamu';
    }
    // END Kartu rekomendasi parfum

}
