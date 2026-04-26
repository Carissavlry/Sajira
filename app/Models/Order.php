<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'consumer_id',
        'merch_pr_id',
        'deliv_mtd',
        'pay_mtd',
        'status',
        'refund_status',
        'cancelled_at',
        'payment_proof',
        'payment_proof_at',
        'pay_verified_at',
        'total_price',
        'deliv_addr',
        'cons_lat',
        'cons_lng',
        'notes',
        'voucher_id',
        'discount_amount',
        'admin_fee',
        'merchant_earning',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function ($order) {
            if ($order->status !== 'cancelled') {
                $order->admin_fee        = $order->total_price * 0.10;
                $order->merchant_earning = $order->total_price - $order->admin_fee;
            } else {
                $order->admin_fee        = 0;
                $order->merchant_earning = 0;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'total_price'       => 'decimal:2',
            'cons_lat'          => 'decimal:7',
            'cons_lng'          => 'decimal:7',
            'cancelled_at'      => 'datetime',
            'payment_proof_at'  => 'datetime',
            'pay_verified_at'   => 'datetime',
        ];
    }

    public static function generateOrderNumber(): string
    {
        $date   = now()->format('Ymd');
        $prefix = 'SAJ-' . $date . '-';
        $last   = self::where('order_number', 'like', $prefix . '%')
                      ->orderByDesc('id')->first();
        $sequence = $last ? (int) substr($last->order_number, -4) + 1 : 1;
        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function isPending(): bool    { return $this->status === 'pending'; }
    public function isPaid(): bool       { return $this->status === 'paid'; }
    public function isProcessing(): bool { return $this->status === 'processing'; }
    public function isShipped(): bool    { return $this->status === 'shipped'; }
    public function isCompleted(): bool  { return $this->status === 'completed'; }
    public function isCancelled(): bool  { return $this->status === 'cancelled'; }

    public function canCancel(): bool
    {
        return in_array($this->status, ['pending', 'paid']);
    }

    public function needsRefund(): bool
    {
        return $this->status === 'paid';
    }

    public function consumer()
    {
        return $this->belongsTo(User::class, 'consumer_id');
    }

    public function merchant()
    {
        return $this->belongsTo(MerchantProfile::class, 'merch_pr_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function paymentProof()
    {
        return $this->hasOne(PaymentProof::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function hasReview(): bool
    {
        return $this->review()->exists();
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }
}