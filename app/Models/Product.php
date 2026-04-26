<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merch_id',
        'category_id',
        'name',
        'description',
        'photo',
        'ori_price',
        'disc_price',
        'stock',
        'max_per_user',
        'avail_time',
        'pickup_deadline', 
        'pickup_mtd',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'ori_price'    => 'decimal:2',
            'disc_price'   => 'decimal:2',
            'is_active'    => 'boolean',
            'stock'        => 'integer',
            'max_per_user' => 'integer',
        ];
    }

    public function merchant()
    {
        return $this->belongsTo(MerchantProfile::class, 'merch_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
 * Cek apakah produk tersedia berdasarkan avail_time & pickup_deadline
 */
    public function isAvailableNow(): bool
    {
        $now = \Carbon\Carbon::now('Asia/Jakarta');

        // Cek pickup_deadline
        if ($this->pickup_deadline) {
            $deadline = \Carbon\Carbon::createFromFormat('H:i:s', $this->pickup_deadline, 'Asia/Jakarta');
            if ($now->gt($deadline)) {
                return false;
            }
        }

        // Cek avail_time (format: "10.00 - 14.00 WIB" atau "10:00 - 14:00 WIB")
        if ($this->avail_time) {
            $cleaned = str_replace([' WIB', 'WIB'], '', $this->avail_time);
            $parts   = array_map('trim', explode('-', $cleaned));
            if (count($parts) === 2) {
                $from = \Carbon\Carbon::createFromFormat('H:i', str_replace('.', ':', trim($parts[0])), 'Asia/Jakarta');
                $to   = \Carbon\Carbon::createFromFormat('H:i', str_replace('.', ':', trim($parts[1])), 'Asia/Jakarta');
                if ($now->lt($from) || $now->gt($to)) {
                    return false;
                }
            }
        }

        return true;
    }

    public function getUnavailableReason(): ?string
    {
        $now = \Carbon\Carbon::now('Asia/Jakarta');

        if ($this->pickup_deadline) {
            $deadline = \Carbon\Carbon::createFromFormat('H:i:s', $this->pickup_deadline, 'Asia/Jakarta');
            if ($now->gt($deadline)) {
                return 'Lewat batas pengambilan (' . $deadline->format('H:i') . ' WIB)';
            }
        }

        if ($this->avail_time) {
            $cleaned = str_replace([' WIB', 'WIB'], '', $this->avail_time);
            $parts   = array_map('trim', explode('-', $cleaned));
            if (count($parts) === 2) {
                $from = \Carbon\Carbon::createFromFormat('H:i', str_replace('.', ':', trim($parts[0])), 'Asia/Jakarta');
                $to   = \Carbon\Carbon::createFromFormat('H:i', str_replace('.', ':', trim($parts[1])), 'Asia/Jakarta');
                if ($now->lt($from)) {
                    return 'Belum tersedia (mulai ' . $from->format('H:i') . ' WIB)';
                }
                if ($now->gt($to)) {
                    return 'Tidak tersedia (berakhir ' . $to->format('H:i') . ' WIB)';
                }
            }
        }

        return null;
    }
}