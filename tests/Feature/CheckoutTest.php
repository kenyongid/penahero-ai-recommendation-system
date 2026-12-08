<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_keeps_the_cart_when_midtrans_is_unavailable(): void
    {
        config(['services.midtrans.server_key' => null]);
        $category = Category::create(['name' => 'Prayer Edition', 'slug' => 'prayer-edition']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Dzuhr',
            'slug' => 'dzuhr',
            'fragrance_family' => 'Fresh Citrus',
            'description' => 'Parfum citrus.',
            'price' => 229000,
            'status' => 'active',
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 1])->assertRedirect(route('cart'));
        $this->patch(route('cart.update', $product), ['quantity' => 2])->assertRedirect(route('cart'));
        $this->get(route('checkout'))->assertRedirect(route('cart'));
        $checkout = $this->get(route('cart'))->assertOk()->assertSee('458.000');
        $payload = [
            'reference' => $checkout->viewData('reference'),
        ];

        $this->post(route('checkout.place'), $payload)
            ->assertRedirect(route('cart'))
            ->assertSessionHas("cart.{$product->id}", 2);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_cart_suggests_related_active_products_and_excludes_items_already_added(): void
    {
        $category = Category::create(['name' => 'Prayer Edition', 'slug' => 'prayer-edition']);
        $makeProduct = fn (string $slug, string $family, string $status = 'active') => Product::create([
            'category_id' => $category->id,
            'name' => ucfirst($slug),
            'slug' => $slug,
            'fragrance_family' => $family,
            'description' => 'Parfum uji.',
            'price' => 229000,
            'status' => $status,
        ]);
        $dzuhr = $makeProduct('dzuhr', 'Fresh Citrus');
        $history = $makeProduct('history', 'Fresh Citrus');
        $ashr = $makeProduct('ashr', 'Floral Fruity');
        $makeProduct('draft', 'Fresh Citrus', 'draft');

        $this->get(route('cart'))->assertOk()->assertSee('Temukan aroma pilihanmu');
        $this->post(route('cart.add', $dzuhr), ['quantity' => 1])->assertRedirect(route('cart'));
        $suggestions = $this->get(route('cart'))->assertOk()->viewData('recommendations');
        $this->assertSame([$history->id, $ashr->id], $suggestions->pluck('id')->all());

        $this->post(route('cart.add', $history), ['quantity' => 1])->assertRedirect(route('cart'));
        $cart = $this->get(route('cart'))->assertOk();
        $this->assertSame([$ashr->id], $cart->viewData('recommendations')->pluck('id')->all());
        $this->assertSame(458000, $cart->viewData('subtotal'));
    }
}
