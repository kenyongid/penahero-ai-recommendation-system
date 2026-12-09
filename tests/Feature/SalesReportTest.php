<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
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

        $this->asAdmin();

        foreach (['day' => [6, 250000], 'week' => [7, 250000], 'month' => [5, 350000], 'year' => [12, 350000]] as $period => [$buckets, $revenue]) {
            $response = $this->get(route('admin.dashboard', ['period' => $period, 'date' => '2026-12-07', 'mode' => 'store']))->assertOk();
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
        $this->asAdmin();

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

        $this->asAdmin();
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

        $page = $this->asAdmin()
            ->get(route('admin.dashboard', ['period' => 'week', 'date' => '2026-12-08', 'mode' => 'store']))
            ->assertOk()->assertSee('Penjualan per parfum')->assertSee('Rincian penjualan harian')->assertSee('Cetak PDF');
        $this->assertSame([
            ['name' => 'Fajr Intense', 'units' => 4, 'orders' => 2, 'revenue' => 450000],
            ['name' => 'Coldgaze', 'units' => 1, 'orders' => 1, 'revenue' => 50000],
        ], $page->viewData('report')['products']);
        $this->assertSame(500000, $page->viewData('report')['revenue']);
        $daily = $page->viewData('report')['daily'];
        $this->assertSame(['2026-12-08', '2026-12-07'], array_keys($daily));
        $this->assertSame([1, 4], array_column($daily, 'units'));
        $this->assertSame([150000, 350000], array_column($daily, 'revenue'));
        $this->assertSame(['Fajr', 'Coldgaze'], array_column($daily['2026-12-07']['products'], 'name'));

        $sandbox = $this->get(route('admin.dashboard', ['period' => 'week', 'date' => '2026-12-08', 'mode' => 'sandbox']))->assertOk();
        $this->assertSame([
            ['name' => 'Coldgaze', 'units' => 1, 'orders' => 1, 'revenue' => 50000],
        ], $sandbox->viewData('report')['products']);
    }

    public function test_product_trends_include_unsold_catalog_items_and_omit_future_intervals(): void
    {
        $this->travelTo(now('UTC')->setDate(2026, 12, 9)->setTime(8, 0));
        $category = Category::create(['name' => 'Koleksi Uji', 'slug' => 'koleksi-uji']);
        $products = collect(range(1, 17))->map(fn (int $number) => Product::create([
            'category_id' => $category->id, 'name' => 'Parfum '.$number, 'slug' => 'parfum-'.$number,
            'fragrance_family' => 'Fresh', 'description' => 'Parfum uji', 'price' => 100000, 'status' => 'active',
        ]));
        $first = $products->first();
        $this->order(200000, '2026-12-08 01:00:00', items: [
            ['product_id' => $first->id, 'name' => $first->name, 'quantity' => 2, 'price' => 100000],
        ]);

        $report = $this->asAdmin()
            ->get(route('admin.dashboard', ['period' => 'week', 'date' => '2026-12-09', 'mode' => 'store']))
            ->assertOk()->assertSee('Terlaris')->assertSee('16 parfum')->viewData('report');

        $this->assertCount(17, $report['ranking']);
        $this->assertSame([0, 2, 0], $report['ranking'][0]['trend']);
        $this->assertSame([0, 0, 0], $report['ranking'][16]['trend']);
        $this->assertSame(2, $report['unit_peak']);
        $this->assertCount(3, $report['trend_buckets']);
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
