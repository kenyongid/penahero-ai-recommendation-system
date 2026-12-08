<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;

class OrderAccess
{
    // START Akses pesanan dari sesi browser
    public static function references(Request $request): array
    {
        return array_values(array_filter(array_unique([
            $request->session()->get('last_order'),
            ...$request->session()->get('order_history', []),
        ])));
    }

    public static function remember(Request $request, Order $order): void
    {
        $references = array_unique([$order->reference, ...self::references($request)]);
        $request->session()->put('order_history', array_slice($references, 0, 30));
    }

    public static function order(Request $request, mixed $reference): Order
    {
        abort_unless(in_array($reference, self::references($request), true), 404);

        return Order::where('reference', $reference)->firstOrFail();
    }
    // END Akses pesanan dari sesi browser

    // START Riwayat dan identitas penerima
    public static function history(Request $request): Collection
    {
        return Order::whereIn('reference', self::references($request))->latest('id')->get();
    }

    public static function historyRevision(Collection $orders): string
    {
        return hash('sha256', $orders->map(fn (Order $order) => $order->receiptRevision())->implode('|'));
    }

    public static function phone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        if (str_starts_with($digits, '62')) {
            return '0'.substr($digits, 2);
        }

        return str_starts_with($digits, '8') ? '0'.$digits : $digits;
    }
    // END Riwayat dan identitas penerima
}
