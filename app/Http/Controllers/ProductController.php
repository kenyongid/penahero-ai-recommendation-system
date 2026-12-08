<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;

class ProductController extends Controller
{
    // START Detail parfum dan rekomendasi
    public function show($slug)
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $relatedProducts = $this->getRelatedProducts($product);
        $verifiedReviews = ProductReview::verifiedPurchase()->where('product_id', $product->id);
        $ratingSummary = (clone $verifiedReviews)->selectRaw('COUNT(*) AS total, AVG(rating) AS average')->first();
        $reviews = $verifiedReviews->latest('updated_at')->latest('id')->limit(6)->get();

        return view('products.show', compact(
            'product',
            'relatedProducts',
            'ratingSummary',
            'reviews',
        ));
    }

    private function getRelatedProducts(Product $product, int $limit = 4)
    {
        return Product::where('id', '!=', $product->id)
            ->where('status', 'active')
            ->orderByRaw('
                CASE
                    WHEN fragrance_family = ? THEN 0
                    WHEN category_id = ? THEN 1
                    ELSE 2
                END
            ', [$product->fragrance_family, $product->category_id])
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }
    // END Detail parfum dan rekomendasi
}
