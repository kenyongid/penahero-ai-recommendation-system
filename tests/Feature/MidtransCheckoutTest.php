<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class MidtransCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.midtrans.server_key' => 'server-key-fixture',
            'services.midtrans.signature_secret' => 'signature-key-fixture',
            'services.midtrans.production' => false,
        ]);
        Http::preventStrayRequests();
    }

    public function test_checkout_creates_and_reuses_a_hosted_snap_session_for_the_server_subtotal(): void
    {
        $url = 'https://app.sandbox.midtrans.com/snap/v1/transactions';
        $redirect = 'https://app.sandbox.midtrans.com/snap/v4/redirection/example';
        Http::fake([$url => Http::response(['redirect_url' => $redirect], 201)]);

        $category = Category::create(['name' => 'Prayer Edition', 'slug' => 'prayer-edition']);
        $product = Product::create([
            'category_id' => $category->id, 'name' => 'Dzuhr', 'slug' => 'dzuhr',
            'fragrance_family' => 'Fresh Citrus', 'description' => 'Parfum uji.',
            'price' => 229000, 'status' => 'active',
        ]);
        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();
        $reference = $this->get(route('cart'))->assertOk()->viewData('reference');
        $checkout = [
            'reference' => $reference, 'subtotal' => 1,
            'name' => 'Pelanggan Uji', 'phone' => '081234567890', 'address' => 'Jalan Contoh 12',
        ];
        $this->post(route('checkout.place'), ['reference' => $reference])
            ->assertSessionHasErrors(['name', 'phone', 'address']);
        $this->assertDatabaseCount('orders', 0);
        $this->post(route('checkout.place'), $checkout)->assertRedirect($redirect);
        $this->post(route('checkout.place'), $checkout)->assertRedirect($redirect);
        $this->post(route('checkout.pay'))->assertRedirect($redirect);
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->url() === $url
            && $request->hasHeader('Authorization', 'Basic '.base64_encode('server-key-fixture:'))
            && $request['transaction_details'] === ['order_id' => $reference, 'gross_amount' => 458000]
            && $request['item_details'][0]['quantity'] === 2
            && $request['expiry']['duration'] === 60
            && $request['page_expiry']['duration'] === 60
            && !isset($request['customer_details']));
        $this->assertDatabaseCount('orders', 1);
        $order = Order::firstOrFail();
        $this->assertSame('Pelanggan Uji', $order->name);
        $this->assertSame('081234567890', $order->phone);
        $this->assertSame('Jalan Contoh 12', $order->address);
        $this->asAdmin()->get(route('admin.orders', ['mode' => 'sandbox']))
            ->assertOk()->assertSee('Pelanggan Uji')->assertSee('081234567890')->assertSee('Jalan Contoh 12');
        $this->assertNull($order->paid_at);
        $this->assertTrue($order->hasRecipient());
        $this->get(route('checkout.confirmation'))->assertOk()->assertSee('Ringkasan pesanan')->assertSee('458.000');
    }

    public function test_signed_notification_uses_verified_status_and_keeps_retries_idempotent(): void
    {
        $order = $this->order();
        $statusUrl = "https://api.sandbox.midtrans.com/v2/{$order->reference}/status";
        $verifiedRecipient = [
            'customer_details' => [
                'first_name' => 'Penerima',
                'last_name' => 'Uji',
                'phone' => '08000000000',
                'shipping_address' => ['address' => 'Jalan Uji No. 12', 'city' => 'Jakarta', 'postal_code' => '12190'],
            ],
        ];
        Http::fake([$statusUrl => Http::sequence()
            ->push($this->gatewayStatus($order, 'pending'))
            ->push($this->gatewayStatus($order, 'settlement') + $verifiedRecipient)
            ->push($this->gatewayStatus($order, 'settlement'))
            ->push($this->gatewayStatus($order, 'pending'))
            ->push($this->gatewayStatus($order, 'refund'))]);

        $payload = [
            ...$this->notification($order),
            'customer_details' => ['first_name' => 'Abaikan', 'address' => 'Alamat tidak terverifikasi'],
        ];
        $this->postJson(route('midtrans.notify'), [...$payload, 'signature_key' => str_repeat('0', 128)])->assertForbidden();
        $this->postJson(route('midtrans.notify'), $this->notification($order, '1.00'))->assertUnprocessable();
        Http::assertNothingSent();

        $this->postJson(route('midtrans.notify'), $payload)->assertOk();
        $this->assertNull($order->fresh()->paid_at);
        $this->assertSame('', $order->fresh()->address);
        $this->postJson(route('midtrans.notify'), $payload)->assertOk();
        $paidAt = $order->fresh()->paid_at;
        $this->assertNotNull($paidAt);
        $this->assertSame('Jalan Uji No. 12, Jakarta, 12190', $order->fresh()->address);
        $this->travel(1)->minutes();
        $this->postJson(route('midtrans.notify'), $payload)->assertOk();
        $this->postJson(route('midtrans.notify'), $payload)->assertOk();
        $this->assertEquals($paidAt, $order->fresh()->paid_at);
        $this->assertSame('settlement', $order->fresh()->midtrans_status);
        $this->assertSame(0, Order::recordedOrders()->count());
        $this->withSession(['last_order' => $order->reference])->get(route('checkout.confirmation'))
            ->assertOk()->assertSee('Nota pembelian')->assertSee('Penerima Uji')->assertSee('Cetak nota');

        $this->postJson(route('midtrans.notify'), $payload)->assertOk();
        $this->assertSame('refund', $order->fresh()->midtrans_status);
        $this->assertNull($order->fresh()->paid_at);
    }

    public function test_return_does_not_trust_client_status_or_mismatched_gateway_totals(): void
    {
        $order = $this->order();
        Http::fake(["https://api.sandbox.midtrans.com/v2/{$order->reference}/status" =>
            Http::response([...$this->gatewayStatus($order, 'settlement'), 'gross_amount' => '1.00'])]);

        $this->withSession(['last_order' => $order->reference])
            ->get(route('checkout.payment-return', ['ref' => $order->reference, 'transaction_status' => 'settlement']))
            ->assertRedirect(route('checkout.confirmation'));
        $this->assertNull($order->fresh()->paid_at);
        $this->asAdmin()
            ->patch(route('admin.orders.payment', $order), ['payment' => 'paid'])->assertForbidden();
    }

    public function test_paid_receipt_has_no_shipping_form_and_admin_can_record_only_missing_recipient_fields(): void
    {
        $order = $this->order();
        $data = ['name' => 'Nama lain', 'phone' => '08000000000', 'address' => 'Jalan Uji Baru'];
        $this->withSession(['last_order' => $order->reference])
            ->patch(route('admin.orders.recipient', $order), $data)->assertRedirect(route('admin.login'));
        $this->asAdmin()
            ->patch(route('admin.orders.recipient', $order), $data)->assertForbidden();
        $order->forceFill(['name' => 'Dari Midtrans', 'paid_at' => now()])->save();

        $this->get(route('checkout.confirmation'))->assertOk()->assertSee('Nota pembelian')
            ->assertDontSee('Lengkapi pengiriman')->assertDontSee('Periksa status pembayaran');
        $this->get(route('admin.orders'))->assertSee('Catat data penerima');
        $this->patch(route('admin.orders.recipient', $order), $data)
            ->assertRedirect(route('admin.orders', ['reference' => $order->reference]));
        $this->assertSame('Dari Midtrans', $order->fresh()->name);
        $this->assertSame('Jalan Uji Baru', $order->fresh()->address);
        $this->get(route('checkout.confirmation'))->assertSee('Jalan Uji Baru')->assertDontSee('Lengkapi pengiriman');
    }

    public function test_expired_unpaid_order_leaves_active_list_but_can_still_reconcile(): void
    {
        $this->freezeTime();
        $expired = $this->order();
        $this->travel(60)->minutes();
        $pending = $this->order();
        Http::fake(["https://api.sandbox.midtrans.com/v2/{$expired->reference}/status" =>
            Http::response($this->gatewayStatus($expired, 'settlement'))]);

        $this->asAdmin()->withSession(['last_order' => $expired->reference]);
        $this->get(route('admin.orders'))->assertSee($pending->reference)->assertDontSee($expired->reference);
        $this->get(route('admin.orders', ['status' => 'expired']))->assertSee($expired->reference)->assertDontSee($pending->reference);
        $this->get(route('checkout.confirmation'))->assertSee('Pembayaran kedaluwarsa')->assertDontSee('Lanjutkan pembayaran');
        $this->post(route('checkout.pay'))->assertRedirect(route('checkout.confirmation'));
        Http::assertNothingSent();

        $this->postJson(route('midtrans.notify'), $this->notification($expired))->assertOk();
        $this->assertNotNull($expired->fresh()->paid_at);
        $this->get(route('admin.orders'))->assertSee($expired->reference);
    }

    private function order(): Order
    {
        return Order::create([
            'reference' => (string) Str::uuid(), 'name' => '', 'phone' => '',
            'address' => '', 'subtotal' => 229000, 'items' => [], 'midtrans_environment' => 'sandbox',
        ]);
    }

    private function gatewayStatus(Order $order, string $state): array
    {
        return [
            'order_id' => $order->reference, 'gross_amount' => '229000.00', 'currency' => 'IDR',
            'status_code' => $state === 'settlement' ? '200' : '201', 'transaction_status' => $state,
        ];
    }

    private function notification(Order $order, string $amount = '229000.00'): array
    {
        return [
            'order_id' => $order->reference,
            'gross_amount' => $amount,
            'status_code' => '200',
            'transaction_status' => 'settlement',
            'signature_key' => hash('sha512', $order->reference.'200'.$amount.'signature-key-fixture'),
        ];
    }
}
