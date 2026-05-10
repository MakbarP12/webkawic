<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use App\Models\Transaction;    // <-- TAMBAHKAN
use App\Models\Chat;           // <-- TAMBAHKAN
use App\Models\VoucherUsage;   // <-- TAMBAHKAN
use App\Models\ApiToken;       // <-- TAMBAHKAN

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'balance',
        'google_id',
        'avatar',
        'chat_status',
        'chat_closed_at',
    ];

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'chat_closed_at' => 'datetime',
        ];
    }

    public function isChatOpen(): bool
    {
        return $this->chat_status === 'open';
    }

    public function isChatClosed(): bool
    {
        return $this->chat_status === 'closed';
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function chats(): HasMany
    {
        return $this->hasMany(Chat::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function voucherUsages(): HasMany
    {
        return $this->hasMany(VoucherUsage::class);
    }

    public function apiTokens(): HasMany
    {
        return $this->hasMany(ApiToken::class);
    }

    public function getFormattedBalanceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->balance, 0, ',', '.');
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
}