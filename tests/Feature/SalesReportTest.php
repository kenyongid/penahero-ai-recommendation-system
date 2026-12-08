<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SalesReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_bucket_paid_orders_by_jakarta_date(): void
    {
        $this->order(100000, '2026-12-06 16:59:59');
        $this->order(250000, '2026-12-06 17:00:00');
        $this->order(400000, null);

        $this->withSession(['admin_logged_in' => true]);

        foreach (['week' => [7, 250000], 'month' => [5, 350000], 'year' => [12, 350000]] as $period => [$buckets, $revenue]) {
            $response = $this->get(route('admin.dashboard', ['period' => $period, 'date' => '2026-12-08', 'mode' => 'store']))->assertOk();
            $report = $response->viewData('report');
            $this->assertCount($buckets, $report['buckets']);
            $this->assertSame($revenue, $report['revenue']);
            $this->assertSame(1, $response->viewData('stats')['pending_orders']);
        }
    }

    public function test_dashboard_and_order_filters_keep_sandbox_totals_separate(): void
    {
        config(['services.midtrans.server_key' => 'fixture', 'services.midtrans.production' => false]);
        $storeOrder = $this->order(100000, '2026-12-08 01:00:00');
        $sandboxOrder = $this->order(398000, '2026-12-08 02:00:00', 'sandbox');
        $sandboxPending = $this->order(159000, null, 'sandbox');
        $this->withSession(['admin_logged_in' => true]);

        $sandbox = $this->get(route('admin.dashboard', ['date' => '2026-12-08']))
            ->assertOk()->assertSee('Rekap pembayaran uji')->assertSee('Rp 398.000');
        $this->assertSame('sandbox', $sandbox->viewData('mode'));
        $this->assertSame(1, $sandbox->viewData('stats')['pending_orders']);
        $this->get(route('admin.orders', ['mode' => 'sandbox']))
            ->assertSee($sandboxOrder->reference)->assertSee($sandboxPending->reference)->assertDontSee($storeOrder->reference);

        $store = $this->get(route('admin.dashboard', ['date' => '2026-12-08', 'mode' => 'store']))
            ->assertOk()->assertSee('Rekap penjualan')->assertSee('Rp 100.000')->assertDontSee('Rp 398.000');
        $this->assertSame(0, $store->viewData('stats')['pending_orders']);
        $this->get(route('admin.orders', ['mode' => 'store']))
            ->assertSee($storeOrder->reference)->assertDontSee($sandboxOrder->reference)->assertDontSee($sandboxPending->reference);
    }

    public function test_only_admin_can_record_or_revert_payment(): void
    {
        $order = $this->order(199000, null);
        $route = route('admin.orders.payment', $order);

        $this->patch($route, ['payment' => 'paid'])->assertRedirect(route('admin.login'));
        $this->assertNull($order->fresh()->paid_at);

        $this->withSession(['admin_logged_in' => true]);
        $this->patch($route, ['payment' => 'paid'])->assertRedirect(route('admin.orders'));
        $firstPayment = $order->fresh()->paid_at;
        $this->assertNotNull($firstPayment);

        $this->travel(2)->minutes();
        $this->patch($route, ['payment' => 'paid'])->assertRedirect(route('admin.orders'));
        $this->assertEquals($firstPayment, $order->fresh()->paid_at);

        $this->patch($route, ['payment' => 'pending'])->assertRedirect(route('admin.orders'));
        $this->assertNull($order->fresh()->paid_at);
    }

    public function test_recap_groups_paid_items_by_perfume_using_receipt_prices(): void
    {
        $fajr = ['product_id' => 10, 'name' => 'Fajr', 'quantity' => 2, 'price' => 100000];
        $coldgaze = ['product_id' => 20, 'name' => 'Coldgaze', 'quantity' => 1, 'price' => 50000];
        $this->order(350000, '2026-12-07 08:00:00', items: [
            $fajr, [...$fajr, 'quantity' => 1], $coldgaze,
        ]);
        $this->order(150000, '2026-12-08 01:00:00', items: [
            [...$fajr, 'name' => 'Fajr Intense', 'quantity' => 1, 'price' => 150000],
        ]);
        $this->order(200000, '2026-12-06 16:59:59', items: [$fajr]);
        $this->order(200000, null, items: [$fajr]);
        $this->order(50000, '2026-12-08 02:00:00', 'sandbox', [$coldgaze]);

        $page = $this->withSession(['admin_logged_in' => true])
            ->get(route('admin.dashboard', ['period' => 'week', 'date' => '2026-12-08', 'mode' => 'store']))
            ->assertOk()->assertSee('Penjualan per parfum')->assertSee('Cetak PDF');
        $this->assertSame([
            ['name' => 'Fajr Intense', 'units' => 4, 'orders' => 2, 'revenue' => 450000],
            ['name' => 'Coldgaze', 'units' => 1, 'orders' => 1, 'revenue' => 50000],
        ], $page->viewData('report')['products']);
        $this->assertSame(500000, $page->viewData('report')['revenue']);

        $sandbox = $this->get(route('admin.dashboard', ['period' => 'week', 'date' => '2026-12-08', 'mode' => 'sandbox']))->assertOk();
        $this->assertSame([
            ['name' => 'Coldgaze', 'units' => 1, 'orders' => 1, 'revenue' => 50000],
        ], $sandbox->viewData('report')['products']);
    }

    private function order(int $subtotal, ?string $paidAt, ?string $environment = null, array $items = []): Order
    {
        $order = new Order([
            'reference' => (string) Str::uuid(),
            'name' => 'Pelanggan Uji',
            'phone' => '08000000000',
            'address' => 'Alamat Uji',
            'items' => $items,
            'subtotal' => $subtotal,
            'midtrans_environment' => $environment,
        ]);
        $order->paid_at = $paidAt;
        $order->save();

        return $order;
    }
}
