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
        ];
        $this->post(route('checkout.place'), $checkout)->assertRedirect($redirect);
        $this->post(route('checkout.place'), $checkout)->assertRedirect($redirect);
        $this->post(route('checkout.pay'))->assertRedirect($redirect);
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->url() === $url
            && $request->hasHeader('Authorization', 'Basic '.base64_encode('server-key-fixture:'))
            && $request['transaction_details'] === ['order_id' => $reference, 'gross_amount' => 458000]
            && $request['item_details'][0]['quantity'] === 2
            && $request['customer_details'] === [
                'collect_name' => 'required', 'collect_phone' => 'required', 'collect_address' => 'required',
            ]);
        $this->assertDatabaseCount('orders', 1);
        $order = Order::firstOrFail();
        $this->assertNull($order->paid_at);
        $this->assertFalse($order->hasRecipient());
        $this->get(route('checkout.confirmation'))->assertOk()->assertSee('Ringkasan pesanan')->assertSee('458.000');
    }

    public function test_signed_notification_uses_verified_status_and_keeps_retries_idempotent(): void
    {
        $order = $this->order();
        $statusUrl = "https://api.sandbox.midtrans.com/v2/{$order->reference}/status";
        Http::fake([$statusUrl => Http::sequence()
            ->push($this->gatewayStatus($order, 'pending'))
            ->push($this->gatewayStatus($order, 'settlement'))
            ->push($this->gatewayStatus($order, 'settlement'))
            ->push($this->gatewayStatus($order, 'pending'))]);

        $payload = [
            ...$this->notification($order),
            'customer_details' => [
                'first_name' => 'Penerima',
                'last_name' => 'Uji',
                'phone' => '08000000000',
                'shipping_address' => ['address' => 'Jalan Uji No. 12', 'city' => 'Jakarta', 'postal_code' => '12190'],
            ],
        ];
        $this->postJson(route('midtrans.notify'), [...$payload, 'signature_key' => str_repeat('0', 128)])->assertForbidden();
        $this->postJson(route('midtrans.notify'), $this->notification($order, '1.00'))->assertUnprocessable();
        Http::assertNothingSent();

        $this->postJson(route('midtrans.notify'), $payload)->assertOk();
        $this->assertNull($order->fresh()->paid_at);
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
        $this->withSession(['admin_logged_in' => true])
            ->patch(route('admin.orders.payment', $order), ['payment' => 'paid'])->assertForbidden();
    }

    public function test_paid_receipt_has_no_shipping_form_and_admin_can_record_only_missing_recipient_fields(): void
    {
        $order = $this->order();
        $data = ['name' => 'Nama lain', 'phone' => '08000000000', 'address' => 'Jalan Uji Baru'];
        $this->withSession(['last_order' => $order->reference])
            ->patch(route('admin.orders.recipient', $order), $data)->assertRedirect(route('admin.login'));
        $this->withSession(['admin_logged_in' => true])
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
