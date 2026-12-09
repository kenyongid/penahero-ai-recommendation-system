<?php

namespace App\Services;

use App\Models\Order;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class Midtrans
{
    // START Lingkungan Midtrans
    public function environment(): string
    {
        return config('services.midtrans.production') ? 'production' : 'sandbox';
    }

    public function readyFor(Order $order): bool
    {
        return $order->midtrans_environment === $this->environment()
            && $this->configured();
    }

    public function configured(): bool
    {
        return filled(config('services.midtrans.server_key'))
            && ($this->environment() === 'sandbox' || filled(config('services.midtrans.signature_secret')));
    }

    public function sandboxActive(): bool
    {
        return $this->environment() === 'sandbox' && $this->configured();
    }
    // END Lingkungan Midtrans

    // START Checkout Midtrans
    public function paymentUrl(Order $order): string
    {
        if (!$this->readyFor($order) || !$order->canPayOnline() || $order->subtotal <= 0) {
            throw new RuntimeException('Midtrans belum siap untuk pesanan ini.');
        }

        $host = $this->host('app');
        $url = $order->midtrans_redirect_url;
        if ($url === null) {
            $response = $this->client(12)->post("https://{$host}/snap/v1/transactions", [
                'transaction_details' => [
                    'order_id' => $order->reference,
                    'gross_amount' => $order->subtotal,
                ],
                'expiry' => [
                    'start_time' => $order->created_at->toImmutable()->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s O'),
                    'unit' => 'minutes',
                    'duration' => Order::PAYMENT_WINDOW_MINUTES,
                ],
                'page_expiry' => [
                    'unit' => 'minutes',
                    'duration' => Order::PAYMENT_WINDOW_MINUTES,
                ],
                'item_details' => array_map(fn (array $item) => [
                    'id' => (string) $item['product_id'],
                    'name' => mb_substr($item['name'], 0, 50),
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                ], $order->items),
                'callbacks' => [
                    'finish' => route('checkout.payment-return', ['ref' => $order->reference]),
                ],
            ]);

            if (!$response->successful()) {
                throw new RuntimeException('Gagal membuat sesi Snap (HTTP '.$response->status().').');
            }
            $url = $response->json('redirect_url');
        }

        $parts = is_string($url) ? parse_url($url) : false;
        if (($parts['scheme'] ?? null) !== 'https' || ($parts['host'] ?? null) !== $host
            || isset($parts['user']) || isset($parts['pass']) || ($parts['port'] ?? 443) !== 443
            || !str_starts_with($parts['path'] ?? '', '/snap/')) {
            throw new RuntimeException('Midtrans mengembalikan URL pembayaran yang tidak valid.');
        }

        if ($order->midtrans_redirect_url === null) {
            $order->midtrans_redirect_url = $url;
            $order->save();
        }

        return $url;
    }
    // END Checkout Midtrans

    // START Validasi notifikasi pembayaran
    public function validSignature(array $payload): bool
    {
        $secret = config('services.midtrans.signature_secret');
        if (blank($secret)) {
            return false;
        }

        $expected = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$secret);

        return hash_equals($expected, $payload['signature_key']);
    }

    public function matchesAmount(Order $order, mixed $amount): bool
    {
        if (!is_string($amount) && !is_int($amount)) {
            return false;
        }

        return preg_match('/^(\d+)(?:\.0{1,2})?$/D', (string) $amount, $parts) === 1
            && ltrim($parts[1], '0') === ltrim((string) $order->subtotal, '0');
    }
    // END Validasi notifikasi pembayaran

    // START Pemeriksaan pembayaran berkala
    public function poll(Order $order): void
    {
        if (!$this->readyFor($order) || !$order->paymentPending() || $order->midtrans_redirect_url === null
            || Cache::has('midtrans:status-forbidden:'.$this->environment())
            || !Cache::add('midtrans:status:'.$order->id, true, 10)) {
            return;
        }

        try {
            $this->sync($order);
        } catch (ConnectionException|RuntimeException $error) {
            Log::warning('Pemeriksaan otomatis Midtrans gagal.', ['order' => $order->reference, 'error' => $error->getMessage()]);
        }
    }

    public function pollLocalOrders(): void
    {
        if (!app()->isLocal() || !$this->configured() || !Cache::add('midtrans:local-poll', true, 8)) {
            return;
        }

        $pending = Order::where('midtrans_environment', $this->environment())->whereNull('paid_at')
            ->whereNotNull('midtrans_redirect_url')
            ->where(fn ($query) => $query->whereNull('midtrans_status')->orWhereIn('midtrans_status', ['pending', 'authorize', 'challenge']))
            ->latest('id');
        $cursor = Cache::get('midtrans:local-poll-cursor');
        $order = ($cursor ? (clone $pending)->where('id', '<', $cursor)->first() : null) ?? $pending->first();

        if ($order) {
            Cache::put('midtrans:local-poll-cursor', $order->id, 120);
            $this->poll($order);
        }
    }
    // END Pemeriksaan pembayaran berkala

    // START Sinkronisasi pembayaran
    public function sync(Order $order, ?string $transactionId = null): bool
    {
        if (!$this->readyFor($order)) {
            throw new RuntimeException('Konfigurasi Midtrans berbeda dari lingkungan pesanan.');
        }

        $host = $this->host('api');
        $identifier = rawurlencode($transactionId ?? $order->midtrans_transaction_id ?? $order->reference);
        $response = $this->client(5)->get("https://{$host}/v2/{$identifier}/status");
        if ($response->status() === 403) {
            Cache::put('midtrans:status-forbidden:'.$this->environment(), true, 60);
            throw new RuntimeException('Midtrans Get Status menolak akses (HTTP 403). Periksa izin Server Key.');
        }
        if ($response->status() === 404 || ($response->successful() && (string) $response->json('status_code') === '404')) {
            return false;
        }

        if (!$response->successful() || $response->json('order_id') !== $order->reference
            || !$this->matchesAmount($order, $response->json('gross_amount'))
            || $response->json('currency', 'IDR') !== 'IDR') {
            throw new RuntimeException('Status Midtrans tidak dapat diverifikasi untuk pesanan ini.');
        }

        $status = $response->json('transaction_status');
        $fraudStatus = $response->json('fraud_status');
        if ($status === 'capture' && $fraudStatus === 'challenge') {
            $status = 'challenge';
        }
        if (in_array($status, ['capture', 'settlement'], true)
            && ((string) $response->json('status_code') !== '200'
                || ($status === 'capture' ? $fraudStatus !== 'accept' : !in_array($fraudStatus, [null, 'accept'], true)))) {
            throw new RuntimeException('Midtrans belum mengonfirmasi pembayaran berhasil.');
        }
        if (!in_array($status, ['pending', 'authorize', 'challenge', 'capture', 'settlement', 'deny', 'cancel',
            'expire', 'failure', 'refund', 'partial_refund', 'chargeback', 'partial_chargeback'], true)) {
            throw new RuntimeException('Status transaksi Midtrans tidak dikenali.');
        }

        $gatewayCustomer = $response->json('customer_details');
        $recipient = $this->recipientFields(is_array($gatewayCustomer) ? $gatewayCustomer : []);
        $paidTime = $status === 'capture' ? $response->json('transaction_time') : $response->json('settlement_time');

        DB::transaction(function () use ($order, $status, $response, $recipient, $paidTime) {
            $current = Order::lockForUpdate()->findOrFail($order->id);
            $current->fillMissingRecipient($recipient);
            $paymentComplete = $current->paid_at !== null;
            if (in_array($current->midtrans_status, ['refund', 'chargeback'], true)
                || ($paymentComplete && in_array($status, ['pending', 'authorize', 'challenge', 'expire', 'failure'], true))
                || ($current->midtrans_status === 'settlement' && $status === 'capture')
                || (in_array($current->midtrans_status, ['partial_refund', 'partial_chargeback'], true)
                    && in_array($status, ['capture', 'settlement'], true))
                || (in_array($current->midtrans_status, ['cancel', 'deny', 'expire', 'failure'], true)
                    && in_array($status, ['pending', 'authorize', 'challenge'], true))) {
                $current->save();

                return;
            }

            $current->midtrans_status = $status;
            $current->midtrans_transaction_id ??= $response->json('transaction_id');
            if (in_array($status, ['capture', 'settlement'], true)) {
                $current->paid_at ??= $this->verifiedPaymentTime($paidTime) ?? now('UTC');
            } elseif (in_array($status, ['cancel', 'deny', 'refund', 'chargeback'], true)) {
                $current->paid_at = null;
            }
            $current->save();
        });

        return true;
    }

    private function verifiedPaymentTime(mixed $value): ?DateTimeImmutable
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/D', $value)) {
            return null;
        }

        $time = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $value, new DateTimeZone('Asia/Jakarta'));

        return $time && $time->format('Y-m-d H:i:s') === $value ? $time->setTimezone(new DateTimeZone('UTC')) : null;
    }
    // END Sinkronisasi pembayaran

    // START Data penerima Midtrans
    private function recipientFields(array $customer): array
    {
        $clean = fn (mixed $value): string => is_string($value) ? trim($value) : '';
        $shipping = $customer['shipping_address'] ?? null;
        $billing = $customer['billing_address'] ?? null;
        $address = is_array($shipping) ? $shipping : (is_array($billing) ? $billing : []);
        $first = $clean($address['first_name'] ?? null) ?: $clean($customer['first_name'] ?? null);
        $last = $clean($address['last_name'] ?? null) ?: $clean($customer['last_name'] ?? null);
        $street = $clean($address['address'] ?? null) ?: $clean($customer['address'] ?? null);
        $phone = $clean($address['phone'] ?? null) ?: $clean($customer['phone'] ?? null);

        return [
            'name' => mb_substr(trim($first.' '.$last) ?: $clean($customer['name'] ?? null), 0, 100),
            'phone' => strlen($phone) <= 24 && preg_match('/^\+?[0-9][0-9 ()-]{6,22}[0-9]$/D', $phone) ? $phone : '',
            'address' => $street === '' ? '' : mb_substr(implode(', ', array_filter([
                $street, $clean($address['city'] ?? null), $clean($address['postal_code'] ?? null),
            ])), 0, 1000),
        ];
    }
    // END Data penerima Midtrans

    private function host(string $prefix): string
    {
        return $prefix.($this->environment() === 'production' ? '.midtrans.com' : '.sandbox.midtrans.com');
    }

    private function client(int $timeout): PendingRequest
    {
        return Http::acceptJson()->withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->withoutRedirecting()->connectTimeout(3)->timeout($timeout);
    }
}
