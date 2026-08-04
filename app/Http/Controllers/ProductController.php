<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = $this->getRelatedProducts($product);

        return view('products.show', compact(
            'product',
            'relatedProducts'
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
}