<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_lookup_requires_the_recipient_phone_and_opens_only_the_verified_receipt(): void
    {
        $order = $this->order();
        $other = $this->order();

        $this->get(route('orders.history'))->assertOk()->assertDontSee($order->reference);
        $this->get(route('orders.receipt', $order->reference))->assertNotFound();
        $this->postJson(route('orders.status', $order->reference))->assertNotFound();
        $this->from(route('orders.history'))->post(route('orders.lookup'), [
            'reference' => $order->reference, 'phone' => '081100000000',
        ])->assertSessionHasErrors('reference');
        $this->post(route('orders.lookup'), [
            'reference' => strtoupper($order->reference), 'phone' => '+62 (812) 3456-7890',
        ])->assertRedirect(route('orders.receipt', $order->reference));
        $this->get(route('orders.history'))->assertSee($order->reference)->assertDontSee($other->reference);
        $this->get(route('orders.receipt', $order->reference))->assertOk()->assertSee('Jalan Uji');
        $this->post(route('checkout.pay'), ['reference' => $other->reference])->assertNotFound();
    }

    public function test_reviews_belong_to_the_selected_paid_order_and_only_real_purchases_are_public(): void
    {
        $category = Category::create(['name' => 'Koleksi', 'slug' => 'koleksi']);
        $product = Product::create([
            'category_id' => $category->id, 'name' => 'Fajr', 'slug' => 'fajr',
            'fragrance_family' => 'Citrus', 'description' => 'Parfum uji.', 'price' => 229000, 'status' => 'active',
        ]);
        $items = [['product_id' => $product->id, 'name' => 'Fajr', 'price' => 229000, 'quantity' => 1]];
        $paid = $this->order(['items' => $items]);
        $paid->forceFill(['paid_at' => now()])->save();
        $sandbox = $this->order(['items' => $items, 'midtrans_environment' => 'sandbox']);

        $this->withSession(['last_order' => $sandbox->reference, 'order_history' => [$paid->reference]]);
        $this->post(route('checkout.review', $product), [
            'reference' => $sandbox->reference, 'display_name' => 'Pembeli uji', 'rating' => 5, 'body' => 'Ulasan Sandbox',
        ])->assertForbidden();
        $sandbox->forceFill(['paid_at' => now()])->save();
        $this->post(route('checkout.review', $product), [
            'reference' => $sandbox->reference, 'display_name' => 'Pembeli uji', 'rating' => 5, 'body' => 'Ulasan Sandbox',
        ])->assertRedirect(route('orders.receipt', $sandbox->reference).'#ulasan');
        $this->get(route('orders.receipt', $paid->reference))->assertSee('Beri ulasan');
        $this->post(route('checkout.review', $product), [
            'reference' => $paid->reference, 'display_name' => 'Pembeli Fajr', 'rating' => 4, 'body' => 'Wangi citrus lembut.',
        ])->assertRedirect(route('orders.receipt', $paid->reference).'#ulasan')->assertSessionHas('review_success', true);
        $this->get(route('orders.receipt', $paid->reference))->assertSee('Syukran sudah memberikan ulasan!')
            ->assertSee('Jazakumullahu khairan.')
            ->assertSee('data-review-success', false)->assertSee('Edit ulasan');
        $this->get(route('orders.receipt', $paid->reference))->assertDontSee('data-review-success', false);
        $this->assertDatabaseHas('product_reviews', ['order_id' => $paid->id, 'product_id' => $product->id, 'rating' => 4]);
        $this->assertDatabaseCount('product_reviews', 2);
        $this->get(route('product.show', $product))->assertSee('4,0 dari 5')->assertSee('Wangi citrus lembut.')->assertDontSee('Ulasan Sandbox');

        config(['services.midtrans.server_key' => 'fixture', 'services.midtrans.production' => false]);
        $this->get(route('home'))->assertSee('Ulasan Sandbox')->assertSee('Ulasan uji Sandbox')->assertSee('Wangi citrus lembut.');
        config(['services.midtrans.production' => true]);
        $this->get(route('home'))->assertDontSee('Ulasan Sandbox')->assertSee('Wangi citrus lembut.');
        config(['services.midtrans.server_key' => null, 'services.midtrans.production' => false]);
        $this->get(route('home'))->assertDontSee('Ulasan Sandbox');
    }

    public function test_verified_settlement_changes_the_customer_and_admin_views(): void
    {
        config(['services.midtrans.server_key' => 'fixture', 'services.midtrans.production' => false]);
        Http::preventStrayRequests();
        $order = $this->order(['midtrans_environment' => 'sandbox']);
        $order->forceFill(['midtrans_redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/test'])->save();
        $this->postJson(route('admin.orders.status'))->assertRedirect(route('admin.login'));
        $this->withSession(['last_order' => $order->reference, 'admin_logged_in' => true]);
        $adminRevision = $this->postJson(route('admin.orders.status'))->assertOk()->json('revision');
        $historyRevision = $this->postJson(route('orders.history-status'))->assertOk()->json('revision');
        $this->get(route('orders.receipt', $order->reference))->assertSee('Menunggu pembayaran')->assertSee('order-live.js');

        Http::fake(["https://api.sandbox.midtrans.com/v2/{$order->reference}/status" => Http::response([
            'order_id' => $order->reference,
            'gross_amount' => '229000.00',
            'transaction_status' => 'settlement',
            'status_code' => '200',
            'settlement_time' => '2026-12-08 10:00:00',
        ])]);
        $this->postJson(route('orders.status', $order->reference))->assertOk()->assertJsonPath('revision', fn ($revision) => $revision !== $order->receiptRevision());
        Http::assertSentCount(1);
        $this->postJson(route('orders.history-status'))->assertJsonPath('revision', fn ($revision) => $revision !== $historyRevision);
        $this->postJson(route('admin.orders.status'))->assertJsonPath('revision', fn ($revision) => $revision !== $adminRevision);
        $this->get(route('orders.receipt', $order->reference))->assertSee('Lunas')->assertSee('Cetak nota')->assertSee('08/12/2026, 10:00 WIB');
        $this->get(route('admin.orders', ['reference' => $order->reference]))->assertSee('Pembayaran diterima')->assertSee('Midtrans Sandbox');
        $report = $this->get(route('admin.dashboard', ['date' => '2026-12-08']))
            ->assertSee('Rekap pembayaran uji')->viewData('report');
        $this->assertSame(1, $report['count']);
        $this->assertSame(229000, $report['revenue']);
    }

    private function order(array $attributes = []): Order
    {
        return Order::create($attributes + [
            'reference' => (string) Str::uuid(), 'name' => 'Penerima', 'phone' => '081234567890',
            'address' => 'Jalan Uji', 'subtotal' => 229000, 'items' => [],
        ]);
    }
}
