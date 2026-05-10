<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_code',
        'user_id',
        'product_id',
        'amount',
        'status',
        'delivery_status',
        // 'tripay_reference',      // ❌ Legacy Tripay — tidak dipakai
        'payment_method',
        // 'payment_channel',       // ❌ Tidak dipakai di Cashify
        'fee_merchant',
        'fee_customer',
        'total_fee',
        'amount_received',
        // 'payment_url',           // ❌ Tidak dipakai di Cashify
        // 'checkout_url',          // ❌ Tidak dipakai di Cashify
        'expired_at',
        'paid_at',
        'confirmed_at',
        'confirmed_by',
        'notes',
        'voucher_code',
        'discount_amount',
        'unique_code',
        'qris_proof',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fee_merchant' => 'decimal:2',
        'fee_customer' => 'decimal:2',
        'total_fee' => 'decimal:2',
        'amount_received' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'unique_code' => 'integer',
        'metadata' => 'array',
        'expired_at' => 'datetime',
        'paid_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // FIX: Pastikan model Chat atau Message — sesuaikan nama model kamu
    public function chats(): HasMany
    {
        return $this->hasMany(Chat::class);
    }

    public function accountData(): HasMany
    {
        return $this->hasMany(AccountData::class);
    }

    // Alternatif: kalau 1 transaksi = 1 akun, pakai HasOne ini saja
    public function deliveredAccount(): HasOne
    {
        return $this->hasOne(AccountData::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }

    // FIX: Tambah 'manual_delivered' agar sesuai controller
    public function isDelivered(): bool
    {
        return in_array($this->delivery_status, ['auto_delivered', 'completed', 'manual_delivered']);
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->amount, 0, ',', '.');
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->grand_total, 0, ',', '.');
    }

    // ✅ Ini accessor, bukan kolom database — jadi aman dipakai
    public function getGrandTotalAttribute(): float
    {
        return max(0, (float) $this->amount 
            + (float) $this->fee_customer 
            + (int) $this->unique_code 
            - (float) $this->discount_amount);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'paid' => 'badge-success',
            'pending' => 'badge-warning',
            'expired' => 'badge-ghost',
            'failed' => 'badge-error',
            'refunded' => 'badge-info',
            default => 'badge-ghost',
        };
    }
}