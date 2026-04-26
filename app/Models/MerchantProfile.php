<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MerchantProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_name',
        'address',
        'address_detail',
        'description',
        'photo',
        'latitude',
        'longitude',
        'open_time',
        'close_time',
        'delivery_radius',
        'status',
        'siup_nib',
        'business_category',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'latitude'        => 'decimal:7',
            'longitude'       => 'decimal:7',
            'delivery_radius' => 'integer',
        ];
    }

    // ── Status Helpers ────────────────────────────────────────
    public function isApproved(): bool   { return $this->status === 'approved'; }
    public function isPending(): bool    { return $this->status === 'pending'; }
    public function isRejected(): bool   { return $this->status === 'rejected'; }
    public function isSuspended(): bool  { return $this->status === 'suspended'; }

    // ── Relasi ────────────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'merch_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'merch_pr_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'merchant_profile_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'merchant_profile_id');
    }

    public function isFavoritedBy(int $userId): bool
    {
        return $this->favorites()->where('user_id', $userId)->exists();
    }

    public function averageRating(): float
    {
        return round($this->rating ?? 0, 1);
    }

    public function totalReviews(): int
    {
        return $this->review_count ?? 0;
    }

    // ── Haversine Formula ─────────────────────────────────────
    public function distanceTo(float $lat, float $lng): float
    {
        $earthRadius = 6371;
        $latFrom = deg2rad($this->latitude);
        $lngFrom = deg2rad($this->longitude);
        $latTo   = deg2rad($lat);
        $lngTo   = deg2rad($lng);
        $latDiff = $latTo - $latFrom;
        $lngDiff = $lngTo - $lngFrom;
        $a = sin($latDiff / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lngDiff / 2) ** 2;
        $c = 2 * asin(sqrt($a));
        return round($earthRadius * $c, 2);
    }

    public function vouchers()
    {
        return $this->hasMany(Voucher::class, 'merch_pr_id');
    }
}
