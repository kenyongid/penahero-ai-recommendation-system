<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\Midtrans;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // START Susunan beranda
    public function index(Request $request, Midtrans $midtrans)
    {
        $products = Product::with('category')->where('status', 'active')->orderBy('id')->get();
        $unitsSold = [];
        $paidOrders = Order::recordedOrders()->whereNotNull('paid_at')->select('id', 'items')->lazyById();

        foreach ($paidOrders as $order) {
            foreach ($order->items as $item) {
                $id = $item['product_id'];
                $unitsSold[$id] = ($unitsSold[$id] ?? 0) + $item['quantity'];
            }
        }

        $ranked = $products->filter(fn (Product $product) => isset($unitsSold[$product->id]))
            ->sortByDesc(fn (Product $product) => $unitsSold[$product->id]);
        $catalogPicks = collect(['fajr', 'dzuhr', 'coldgaze', 'feels-like-a-dream'])
            ->map(fn (string $slug) => $products->firstWhere('slug', $slug))->filter();
        $bestSellers = $ranked->concat($catalogPicks)->unique('id')->take(4)->values();
        $slides = $bestSellers->map(fn (Product $product) => [
            'product' => $product,
            'photo' => $product->publicImageUrl(),
        ])->filter(fn (array $slide) => $slide['photo'])->values();

        $collections = $products->groupBy(fn (Product $product) => $product->category?->name ?? 'Penahero')
            ->map(fn ($collection) => $collection->take(4));

        return view('home', compact('bestSellers', 'slides', 'collections') + $this->reviewData($request, $midtrans, true));
    }
    // END Susunan beranda

    // START Filter dan daftar ulasan
    public function reviews(Request $request, Midtrans $midtrans)
    {
        return view('reviews.index', $this->reviewData($request, $midtrans, false));
    }

    private function reviewData(Request $request, Midtrans $midtrans, bool $preview): array
    {
        $reviewProducts = Product::where('status', 'active')->orderBy('name')->get(['id', 'slug', 'name']);
        $slug = $request->query('parfum');
        $product = is_string($slug) ? $reviewProducts->whereStrict('slug', $slug)->first() : null;
        $rating = filter_var($request->query('bintang'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 5],
        ]);
        $reviewFilters = array_filter(['parfum' => $product?->slug, 'bintang' => $rating]);

        $query = ProductReview::with(['product', 'order:id,midtrans_environment'])
            ->whereHas('product', fn ($product) => $product->where('status', 'active'))
            ->verifiedPurchase($midtrans->sandboxActive())
            ->when($product, fn ($query) => $query->where('product_id', $product->id))
            ->when($rating, fn ($query) => $query->where('rating', $rating))
            ->latest('updated_at')->latest('id');

        $filters = compact('reviewProducts', 'reviewFilters');
        if (!$preview) {
            return $filters + ['reviews' => $query->paginate(12)->appends($reviewFilters)];
        }

        $matches = $query->limit(7)->get();

        return $filters + ['reviews' => $matches->take(6), 'moreReviews' => $matches->count() > 6];
    }
    // END Filter dan daftar ulasan
}
