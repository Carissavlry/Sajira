<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Voucher extends Model
{
    protected $fillable = [
        'merch_pr_id', 'code', 'description', 'type', 'value',
        'min_order', 'max_discount', 'max_uses', 'used_count',
        'valid_from', 'valid_until', 'is_active',
    ];

    protected $casts = [
        'valid_from'   => 'datetime',
        'valid_until'  => 'datetime',
        'is_active'    => 'boolean',
        'merch_pr_id'  => 'integer',
        'used_count'   => 'integer',
        'max_uses'     => 'integer',
        'value'        => 'float',
        'min_order'    => 'float',
        'max_discount' => 'float',
    ];

    public function merchant()
    {
        return $this->belongsTo(MerchantProfile::class, 'merch_pr_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isValid(float $orderTotal, int $merchantId): bool
    {
        if (!$this->is_active) return false;
        if ((int) $this->merch_pr_id !== (int) $merchantId) return false;
        if ((int) $this->used_count >= (int) $this->max_uses) return false;
        if ((float) $orderTotal < (float) $this->min_order) return false;
        $now = now()->setTimezone(config('app.timezone'));
        if ($this->valid_from && $now->lt($this->valid_from->setTimezone(config('app.timezone')))) return false;
        if ($this->valid_until && $now->gt($this->valid_until->setTimezone(config('app.timezone')))) return false;
        return true;
    }

    public function calculateDiscount(float $orderTotal): float
    {
        if ($this->type === 'percent') {
            $discount = $orderTotal * ((float) $this->value / 100);
            if ($this->max_discount) {
                $discount = min($discount, (float) $this->max_discount);
            }
            return round($discount);
        }
        return min((float) $this->value, $orderTotal);
    }
}