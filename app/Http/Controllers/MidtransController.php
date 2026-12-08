<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Midtrans;
use App\Services\OrderAccess;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class MidtransController extends Controller
{
    // START Pengalihan dan cek pembayaran
    public function returned(Request $request, Midtrans $midtrans)
    {
        $reference = $request->query('ref', $request->query('order_id'));
        if (!in_array($reference, OrderAccess::references($request), true)) {
            return to_route('orders.history');
        }

        $order = OrderAccess::order($request, $reference);
        $transactionId = $request->query('transaction_id');
        $transactionId = is_string($transactionId) && preg_match('/^[A-Za-z0-9_-]{1,64}$/D', $transactionId) ? $transactionId : null;

        return redirect($this->receiptUrl($request, $order))->with('payment_notice', $this->refreshNotice($order, $midtrans, $transactionId));
    }

    public function refresh(Request $request, Midtrans $midtrans)
    {
        $order = OrderAccess::order($request, $request->input('reference', $request->session()->get('last_order')));

        return redirect($this->receiptUrl($request, $order))->with('payment_notice', $this->refreshNotice($order, $midtrans));
    }

    private function refreshNotice(Order $order, Midtrans $midtrans, ?string $transactionId = null): string
    {
        abort_unless($order->midtrans_environment, 404);

        try {
            return $midtrans->sync($order, $transactionId)
                ? 'Status pembayaran sudah diperbarui.'
                : 'Midtrans belum mencatat transaksi untuk pesanan ini.';
        } catch (ConnectionException|RuntimeException $error) {
            Log::warning('Status Midtrans belum bisa diperbarui.', ['order' => $order->reference, 'error' => $error->getMessage()]);
            return 'Status pembayaran belum bisa diperiksa. Coba lagi sebentar.';
        }
    }
    // END Pengalihan dan cek pembayaran

    // START Pembaruan status otomatis
    public function orderStatus(Request $request, Midtrans $midtrans, string $reference)
    {
        $order = OrderAccess::order($request, $reference);
        $midtrans->poll($order);

        return $this->revision($order->refresh()->receiptRevision());
    }

    public function historyStatus(Request $request)
    {
        return $this->revision(OrderAccess::historyRevision(OrderAccess::history($request)));
    }

    public function adminStatus(Midtrans $midtrans)
    {
        $midtrans->pollLocalOrders();

        return $this->revision(Order::paymentRevision());
    }

    private function revision(string $revision)
    {
        return response()->json(['revision' => $revision])->header('Cache-Control', 'private, no-store');
    }
    // END Pembaruan status otomatis

    // START Webhook Midtrans
    public function notify(Request $request, Midtrans $midtrans)
    {
        abort_unless(filled(config('services.midtrans.signature_secret')), 503);
        $validator = Validator::make($request->all(), [
            'order_id' => ['required', 'uuid'],
            'status_code' => ['required', 'regex:/^\d{3}$/D'],
            'gross_amount' => ['required', 'regex:/^\d+(?:\.\d{1,2})?$/D'],
            'signature_key' => ['required', 'string', 'size:128'],
            'transaction_id' => ['nullable', 'regex:/^[A-Za-z0-9_-]{1,64}$/D'],
            'customer_details' => ['sometimes', 'array'],
        ]);
        abort_if($validator->fails(), 422);
        $payload = $validator->validated();
        abort_unless($midtrans->validSignature($payload), 403);

        $order = Order::where('reference', $payload['order_id'])
            ->where('midtrans_environment', $midtrans->environment())->firstOrFail();
        abort_unless($midtrans->matchesAmount($order, $payload['gross_amount']), 422);

        try {
            $verified = $midtrans->sync($order, $payload['transaction_id'] ?? null, $payload['customer_details'] ?? []);
        } catch (ConnectionException|RuntimeException $error) {
            Log::warning('Notifikasi Midtrans belum terverifikasi.', ['order' => $order->reference, 'error' => $error->getMessage()]);

            return response()->noContent(503);
        }

        return response()->noContent($verified ? 200 : 503);
    }
    // END Webhook Midtrans

    private function receiptUrl(Request $request, Order $order): string
    {
        return $request->session()->get('last_order') === $order->reference && !$request->has('reference')
            ? route('checkout.confirmation') : route('orders.receipt', $order->reference);
    }
}
