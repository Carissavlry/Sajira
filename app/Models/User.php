<?php

namespace App\Models;

use App\Notifications\Auth\ResetPasswordNotification;
use App\Notifications\Auth\VerifyEmailNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_suspended',
        'suspension_reason',
        'phone',
        'address',
        'photo',
        'oauth_prov',
        'oauth_id',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'oauth_id',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_suspended'      => 'boolean',
        ];
    }

    // ── Helpers Role ──────────────────────────────────────
    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isMerchant(): bool { return $this->role === 'merchant'; }
    public function isConsumer(): bool { return $this->role === 'consumer'; }

    // ── Relasi ────────────────────────────────────────────
    public function merchantProfile()
    {
        return $this->hasOne(MerchantProfile::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'consumer_id');
    }

    public function addresses()
    {
        return $this->hasMany(UserAddress::class);
    }

    public function defaultAddress()
    {
        return $this->hasOne(UserAddress::class)->where('is_default', true);
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification());
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function notifications()
    {
        return $this->hasMany(\App\Models\Notification::class);
    }

    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->whereNull('read_at')->count();
    }
}
