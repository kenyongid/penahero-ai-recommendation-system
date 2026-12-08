<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class HomeMerchandisingTest extends TestCase
{
    use RefreshDatabase;

    public function test_paid_sales_determine_best_sellers_and_verified_reviews_are_shown(): void
    {
        $category = Category::create(['name' => 'Prayer Edition', 'slug' => 'prayer-edition']);
        $fajr = $this->product($category, 'fajr');
        $coldgaze = $this->product($category, 'coldgaze');
        $order = Order::create([
            'reference' => (string) Str::uuid(),
            'name' => 'Nama privat',
            'phone' => '08000000000',
            'address' => 'Alamat uji',
            'subtotal' => 750000,
            'items' => [
                ['product_id' => $fajr->id, 'quantity' => 1],
                ['product_id' => $coldgaze->id, 'quantity' => 4],
            ],
        ]);
        $review = ['display_name' => 'Pembeli parfum', 'rating' => 4, 'body' => 'Citrusnya menyenangkan.'];
        $url = route('checkout.review', $coldgaze);

        $initial = $this->get(route('home'))->assertOk()->assertSee('Belum ada ulasan.');
        $this->assertSame($fajr->id, $initial->viewData('bestSellers')->first()->id);
        $this->post($url, $review)->assertNotFound();
        $this->withSession(['last_order' => $order->reference])->post($url, $review)->assertForbidden();

        $order->paid_at = now();
        $order->save();
        $this->post($url, $review)->assertRedirect(route('checkout.confirmation').'#ulasan');
        $this->post($url, $review)->assertRedirect();
        $this->assertDatabaseCount('product_reviews', 1);

        $page = $this->get(route('home'))->assertOk()
            ->assertSee('4 dari 5 bintang')
            ->assertSee('Citrusnya menyenangkan.')
            ->assertDontSee('Nama privat');
        $this->assertSame($coldgaze->id, $page->viewData('bestSellers')->first()->id);
    }

    public function test_home_preview_and_paginated_reviews_keep_both_filters(): void
    {
        $category = Category::create(['name' => 'Prayer Edition', 'slug' => 'prayer-edition']);
        $fajr = $this->product($category, 'fajr');
        $coldgaze = $this->product($category, 'coldgaze');

        for ($number = 1; $number <= 13; $number++) {
            $this->review($fajr, 5, 'Ulasan Fajr nomor '.$number.'.');
        }

        $this->review($fajr, 4, 'Ulasan Fajr empat bintang.');
        $this->review($coldgaze, 5, 'Ulasan Coldgaze lima bintang.');
        $this->review($fajr, 5, 'Ulasan pesanan belum lunas.', paid: false);

        $filters = ['parfum' => 'fajr', 'bintang' => 5];
        $page = $this->get(route('home', $filters))->assertOk()
            ->assertSee(route('reviews.index', $filters))->assertSee('Lihat selengkapnya')
            ->assertSee('Ulasan Fajr nomor 13.')->assertDontSee('Ulasan Fajr nomor 7.')
            ->assertDontSee('Ulasan Coldgaze lima bintang.')->assertDontSee('Ulasan Fajr empat bintang.');
        $this->assertCount(6, $page->viewData('reviews'));

        $all = $this->get(route('reviews.index', $filters))->assertOk()
            ->assertSee('Ulasan Fajr nomor 7.')->assertDontSee('Ulasan pesanan belum lunas.');
        $this->assertSame(13, $all->viewData('reviews')->total());
        $this->get($all->viewData('reviews')->nextPageUrl())->assertOk()
            ->assertSee('Ulasan Fajr nomor 1.')->assertDontSee('Ulasan Coldgaze lima bintang.');

        $this->get(route('home', ['parfum' => 'coldgaze', 'bintang' => 4]))
            ->assertSee('Belum ada ulasan yang cocok dengan filter ini.')->assertDontSee('Lihat selengkapnya');
    }

    private function review(Product $product, int $rating, string $body, bool $paid = true): void
    {
        $order = Order::create([
            'reference' => (string) Str::uuid(),
            'name' => 'Penerima Uji',
            'phone' => '08000000000',
            'address' => 'Alamat Uji',
            'subtotal' => $product->price,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);
        if ($paid) {
            $order->forceFill(['paid_at' => now()])->save();
        }
        ProductReview::create([
            'order_id' => $order->id, 'product_id' => $product->id,
            'display_name' => 'Pembeli Uji', 'rating' => $rating, 'body' => $body,
        ]);
    }

    private function product(Category $category, string $slug): Product
    {
        return Product::create([
            'category_id' => $category->id,
            'name' => ucfirst($slug),
            'slug' => $slug,
            'fragrance_family' => 'Fresh Citrus',
            'description' => 'Parfum uji.',
            'price' => 150000,
            'status' => 'active',
        ]);
    }
}
