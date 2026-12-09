<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\Midtrans;
use App\Services\OrderAccess;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class CartController extends Controller
{
    // START Keranjang pelanggan
    public function index(Request $request, Midtrans $midtrans)
    {
        $items = $this->items($request);

        $products = $items->pluck('product');
        $recommendations = Product::with('category')
            ->where('status', 'active')
            ->whereNotIn('id', $products->pluck('id'));

        if ($products->isNotEmpty()) {
            $families = $products->pluck('fragrance_family')->unique()->values()->all();
            $categories = $products->pluck('category_id')->unique()->values()->all();
            $familyBindings = implode(', ', array_fill(0, count($families), '?'));
            $categoryBindings = implode(', ', array_fill(0, count($categories), '?'));

            $recommendations->orderByRaw(
                "CASE WHEN fragrance_family IN ({$familyBindings}) THEN 0 WHEN category_id IN ({$categoryBindings}) THEN 1 ELSE 2 END",
                [...$families, ...$categories],
            );
        }

        return view('shop.cart', [
            'items' => $items,
            'subtotal' => $items->sum('total'),
            'reference' => $items->isEmpty() ? null : $this->checkoutReference($request),
            'paymentMode' => $midtrans->configured() ? $midtrans->environment() : null,
            'recommendations' => $recommendations->latest('id')->limit(4)->get(),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->status === 'active', 404);
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $existing = $request->session()->get("cart.{$product->id}", 0);
        $request->session()->put("cart.{$product->id}", min(99, $existing + $data['quantity']));
        $request->session()->forget('checkout_reference');

        return to_route('cart')->with('status', "{$product->name} masuk ke keranjang.");
    }

    public function update(Request $request, Product $product)
    {
        abort_unless($product->status === 'active' && $request->session()->has("cart.{$product->id}"), 404);
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $request->session()->put("cart.{$product->id}", (int) $data['quantity']);
        $request->session()->forget('checkout_reference');

        return to_route('cart');
    }

    public function remove(Request $request, Product $product)
    {
        $request->session()->forget("cart.{$product->id}");
        $request->session()->forget('checkout_reference');

        return to_route('cart');
    }
    // END Keranjang pelanggan

    // START Checkout Midtrans
    public function checkout()
    {
        return to_route('cart');
    }

    public function placeOrder(Request $request, Midtrans $midtrans)
    {
        $data = $request->validate([
            'reference' => ['required', 'uuid'],
        ]);

        if ($request->session()->get('last_order') === $data['reference']) {
            $order = Order::where('reference', $data['reference'])->firstOrFail();

            return $this->openPayment($order, $midtrans);
        }
        if ($request->session()->get('checkout_reference') !== $data['reference']) {
            return to_route('cart')->with('status', 'Keranjang berubah. Periksa kembali pesananmu.');
        }
        $items = $this->items($request);
        if ($items->isEmpty()) {
            return to_route('cart');
        }
        if (!$midtrans->configured() || $items->sum('total') <= 0) {
            return to_route('cart')->with('status', 'Pembayaran Midtrans belum tersedia. Isi keranjangmu masih tersimpan.');
        }

        $recipient = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:24', 'regex:/^\+?[0-9][0-9 ()-]{6,22}[0-9]$/'],
            'address' => ['required', 'string', 'max:1000'],
        ], [
            'phone.regex' => 'Masukkan nomor telepon penerima yang valid.',
        ], ['name' => 'nama penerima', 'phone' => 'nomor telepon', 'address' => 'alamat pengiriman']);

        $order = Order::firstOrCreate(['reference' => $data['reference']], [
            ...$recipient,
            'subtotal' => $items->sum('total'),
            'midtrans_environment' => $midtrans->environment(),
            'items' => $items->map(fn (array $item) => [
                'product_id' => $item['product']->id,
                'name' => $item['product']->name,
                'price' => $item['product']->price,
                'quantity' => $item['quantity'],
            ])->values()->all(),
        ]);

        $request->session()->put('last_order', $order->reference);
        OrderAccess::remember($request, $order);
        $request->session()->forget(['cart', 'checkout_reference']);

        return $this->openPayment($order, $midtrans);
    }

    public function pay(Request $request, Midtrans $midtrans)
    {
        $order = $this->requestedOrder($request);

        return $this->openPayment($order, $midtrans, $this->receiptUrl($request, $order));
    }

    private function openPayment(Order $order, Midtrans $midtrans, ?string $receipt = null)
    {
        $receipt ??= route('checkout.confirmation');
        if (!$order->canPayOnline() || !$midtrans->readyFor($order)) {
            return redirect($receipt);
        }

        try {
            return redirect()->away($midtrans->paymentUrl($order));
        } catch (ConnectionException|RuntimeException $error) {
            Log::warning('Tidak dapat membuka Midtrans Snap.', ['order' => $order->reference, 'error' => $error->getMessage()]);

            return redirect($receipt)->with('payment_notice', 'Halaman pembayaran belum tersedia. Coba lagi sebentar.');
        }
    }
    // END Checkout Midtrans

    // START Pencarian riwayat pesanan
    public function history(Request $request)
    {
        $orders = OrderAccess::history($request);
        $revision = OrderAccess::historyRevision($orders);

        return response()->view('shop.orders', compact('orders', 'revision'))->header('Cache-Control', 'private, no-store');
    }

    public function lookup(Request $request)
    {
        $data = $request->validate([
            'reference' => ['required', 'uuid'],
            'phone' => ['required', 'string', 'max:24', 'regex:/^\+?[0-9][0-9 ()-]{6,22}[0-9]$/'],
        ], [
            'reference.uuid' => 'Masukkan nomor nota atau ID pesanan lengkap.',
            'phone.regex' => 'Masukkan nomor telepon yang dipakai untuk pesanan.',
        ]);

        $order = Order::where('reference', strtolower($data['reference']))->first();
        $phone = OrderAccess::phone($data['phone']);
        if (!$order || strlen($phone) < 8 || !hash_equals(OrderAccess::phone($order->phone ?? ''), $phone)) {
            return to_route('orders.history')->withErrors(['reference' => 'Pesanan tidak ditemukan. Periksa kembali nomor nota dan nomor telepon.'])
                ->withInput($request->only('reference'));
        }

        OrderAccess::remember($request, $order);

        return to_route('orders.receipt', $order->reference);
    }
    // END Pencarian riwayat pesanan

    // START Nota pesanan
    public function confirmation(Request $request, Midtrans $midtrans, ?string $reference = null)
    {
        $order = OrderAccess::order($request, $reference ?? $request->session()->get('last_order'));
        $reviewProducts = collect();
        $reviews = collect();

        if ($order->paid_at) {
            $reviewProducts = Product::whereKey(array_column($order->items, 'product_id'))
                ->where('status', 'active')->get();
            $reviews = ProductReview::where('order_id', $order->id)->get()->keyBy('product_id');
        }

        $midtransReady = $midtrans->readyFor($order);

        return response()->view('shop.confirmation', compact('order', 'reviewProducts', 'reviews', 'midtransReady'))
            ->header('Cache-Control', 'private, no-store');
    }
    // END Nota pesanan

    // START Ulasan pascapembelian
    public function review(Request $request, Product $product)
    {
        $order = $this->requestedOrder($request);
        abort_unless($product->status === 'active' &&
            in_array($product->id, array_column($order->items, 'product_id'), true), 403);
        abort_unless($order->paid_at, 403);

        $data = $request->validateWithBag("review{$product->id}", [
            'display_name' => ['required', 'string', 'max:60'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($order, $product, $data) {
            $current = Order::lockForUpdate()->findOrFail($order->id);
            abort_unless($current->paid_at, 403);
            ProductReview::updateOrCreate(['order_id' => $order->id, 'product_id' => $product->id], $data);
        });

        return redirect($this->receiptUrl($request, $order).'#ulasan')->with('review_success', true);
    }
    // END Ulasan pascapembelian

    // START Otorisasi permintaan nota
    private function requestedOrder(Request $request): Order
    {
        return OrderAccess::order($request, $request->input('reference', $request->session()->get('last_order')));
    }

    private function receiptUrl(Request $request, Order $order): string
    {
        return $request->has('reference') ? route('orders.receipt', $order->reference) : route('checkout.confirmation');
    }
    // END Otorisasi permintaan nota

    // START Pengelolaan pesanan admin
    public function orders(Request $request)
    {
        $data = $request->validate([
            'reference' => ['nullable', 'uuid'],
            'mode' => ['nullable', 'in:store,sandbox'],
            'status' => ['nullable', 'in:expired'],
        ]);
        $reference = $data['reference'] ?? null;
        $mode = $data['mode'] ?? null;
        $expired = ($data['status'] ?? null) === 'expired';
        $paymentRevision = Order::paymentRevision();
        $orders = Order::when($mode, fn ($query) => $query->forSalesMode($mode))
            ->when($reference, fn ($query) => $query->where('reference', strtolower($reference)))
            ->when($expired, fn ($query) => $query->expiredPayments())
            ->when(!$expired && !$reference, fn ($query) => $query->whereNot(fn ($query) => $query->expiredPayments()))
            ->latest('id')->paginate(15)->withQueryString();

        return view('admin.orders', compact('orders', 'paymentRevision', 'reference', 'mode', 'expired'));
    }

    public function updatePayment(Request $request, Order $order)
    {
        abort_if($order->midtrans_environment !== null, 403);

        $data = $request->validate(['payment' => ['required', 'in:paid,pending']]);
        $query = Order::whereKey($order->id);

        if ($data['payment'] === 'paid') {
            $query->whereNull('paid_at')->update(['paid_at' => now('UTC')]);
        } else {
            $query->whereNotNull('paid_at')->update(['paid_at' => null]);
        }

        return to_route('admin.orders')->with('success', 'Status pembayaran diperbarui.');
    }

    public function updateRecipient(Request $request, Order $order)
    {
        DB::transaction(function () use ($request, $order) {
            $current = Order::lockForUpdate()->findOrFail($order->id);
            abort_unless($current->paid_at && $current->midtrans_environment, 403);

            $rules = [
                'name' => ['required', 'string', 'max:100'],
                'phone' => ['required', 'string', 'max:24', 'regex:/^\+?[0-9][0-9 ()-]{6,22}[0-9]$/'],
                'address' => ['required', 'string', 'max:1000'],
            ];
            $missing = array_filter($rules, fn ($rule, $field) => blank($current->{$field}), ARRAY_FILTER_USE_BOTH);
            $current->fillMissingRecipient($request->validateWithBag('recipient'.$current->id, $missing));
            $current->save();
        });

        return to_route('admin.orders', ['reference' => $order->reference])->with('success', 'Data penerima sudah tersimpan.');
    }
    // END Pengelolaan pesanan admin

    // START Data keranjang sesi
    private function items(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $items = Product::whereKey(array_keys($cart))->where('status', 'active')->get()
            ->map(fn (Product $product) => [
                'product' => $product,
                'quantity' => $cart[$product->id],
                'total' => $product->price * $cart[$product->id],
            ]);

        $request->session()->put('cart', $items->mapWithKeys(fn (array $item) => [
            $item['product']->id => $item['quantity'],
        ])->all());

        return $items;
    }

    private function checkoutReference(Request $request): string
    {
        $reference = $request->session()->get('checkout_reference') ?? (string) Str::uuid();
        $request->session()->put('checkout_reference', $reference);

        return $reference;
    }
    // END Data keranjang sesi
}
