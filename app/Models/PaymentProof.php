<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentProof extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'proof_photo',
        'uploaded_at',
        'payment_status',
        'verified_at',
        'verified_by',
        'rejection_note',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isPending(): bool    { return $this->payment_status === 'pending'; }
    public function isConfirmed(): bool  { return $this->payment_status === 'confirmed'; }
    public function isRejected(): bool   { return $this->payment_status === 'rejected'; }
}