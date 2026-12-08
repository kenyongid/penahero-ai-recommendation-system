<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Order extends Model
{
    protected $fillable = ['reference', 'name', 'phone', 'address', 'items', 'subtotal', 'midtrans_environment'];

    protected $hidden = ['midtrans_redirect_url'];

    protected $casts = [
        'items' => 'array',
        'subtotal' => 'integer',
        'paid_at' => 'datetime',
        'midtrans_redirect_url' => 'encrypted',
    ];

    public function scopeRecordedOrders(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {
            $query->whereNull('midtrans_environment')->orWhere('midtrans_environment', 'production');
        });
    }

    public function scopeForSalesMode(Builder $query, string $mode): Builder
    {
        return $mode === 'sandbox' ? $query->where('midtrans_environment', 'sandbox') : $query->recordedOrders();
    }

    public function canPayOnline(): bool
    {
        return $this->midtrans_environment !== null && !$this->paid_at
            && in_array($this->midtrans_status, [null, 'pending'], true);
    }

    public function paymentPending(): bool
    {
        return !$this->paid_at && in_array($this->midtrans_status, [null, 'pending', 'authorize', 'challenge'], true);
    }

    public function receiptRevision(): string
    {
        return hash('sha256', serialize([
            $this->reference, $this->midtrans_status, $this->paid_at?->timestamp,
            $this->name, $this->phone, $this->address,
        ]));
    }

    public static function paymentRevision(): string
    {
        $summary = self::query()->selectRaw('midtrans_environment, midtrans_status, COUNT(*) AS orders_count, COUNT(paid_at) AS paid_count, MAX(updated_at) AS last_change')
            ->groupBy('midtrans_environment', 'midtrans_status')->orderBy('midtrans_environment')->orderBy('midtrans_status')
            ->toBase()->get();

        return hash('sha256', $summary->toJson());
    }

    public function hasRecipient(): bool
    {
        return filled($this->name) && filled($this->phone) && filled($this->address);
    }

    public function fillMissingRecipient(array $data): void
    {
        foreach (['name', 'phone', 'address'] as $field) {
            if (blank($this->{$field}) && filled($data[$field] ?? null)) {
                $this->{$field} = $data[$field];
            }
        }
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->midtrans_status) {
            'challenge', 'authorize' => 'Sedang diverifikasi',
            'deny', 'failure' => 'Pembayaran gagal',
            'expire' => 'Pembayaran kedaluwarsa',
            'cancel' => 'Pembayaran dibatalkan',
            'refund' => 'Dana dikembalikan',
            'partial_refund' => 'Dana dikembalikan sebagian',
            'chargeback', 'partial_chargeback' => 'Pembayaran disengketakan',
            default => $this->paid_at ? 'Lunas' : 'Menunggu pembayaran',
        };
    }
}
