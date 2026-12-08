<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    protected $fillable = ['order_id', 'product_id', 'display_name', 'rating', 'body'];

    protected $casts = ['rating' => 'integer'];

    // START Ulasan pesanan terverifikasi
    public function scopeVerifiedPurchase(Builder $query, bool $includeSandbox = false): Builder
    {
        return $query->whereHas('order', function (Builder $order) use ($includeSandbox) {
            $order->whereNotNull('paid_at')->where(fn (Builder $mode) => $mode->recordedOrders()
                ->when($includeSandbox, fn (Builder $mode) => $mode->orWhere('midtrans_environment', 'sandbox')));
        });
    }
    // END Ulasan pesanan terverifikasi

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
