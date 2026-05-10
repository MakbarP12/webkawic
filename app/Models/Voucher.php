<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Voucher extends Model
{
    protected $fillable = [
        'code',
        'type',
        'amount',
        'min_purchase',
        'max_discount',
        'max_usage',
        'usage_count',
        'per_user_limit',
        'valid_from',
        'valid_until',
        'is_active',
        'description',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'is_active' => 'boolean',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function usages(): HasMany
    {
        return $this->hasMany(VoucherUsage::class);
    }

    /**
     * Generate kode voucher unik
     */
    public static function generateCode(string $prefix = 'GS'): string
    {
        do {
            $code = $prefix . '-' . strtoupper(Str::random(8));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /**
     * Cek apakah voucher masih valid
     */
    public function isValid(): bool
    {
        if (!$this->is_active) return false;
        
        // FIX: Hanya cek max_usage kalau tidak null
        if ($this->max_usage !== null && $this->usage_count >= $this->max_usage) {
            return false;
        }
        
        if ($this->valid_from && now()->lt($this->valid_from)) return false;
        if ($this->valid_until && now()->gt($this->valid_until)) return false;

        return true;
    }

    /**
     * Cek apakah user sudah melebihi limit penggunaan
     */
    public function isUsableByUser(int $userId): bool
    {
        if (!$this->isValid()) return false;

        // FIX: Kalau per_user_limit null = unlimited usage
        if ($this->per_user_limit === null) return true;

        $usageCount = $this->usages()->where('user_id', $userId)->count();
        return $usageCount < $this->per_user_limit;
    }

    /**
     * Hitung diskon berdasarkan subtotal
     */
    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal < (float) $this->min_purchase) return 0;

        $discount = match ($this->type) {
            'balance' => (float) $this->amount,
            'discount_fixed' => (float) $this->amount,
            'discount_percent' => ($subtotal * (float) $this->amount) / 100,
            default => 0,
        };

        // Cap at max_discount for percent type
        if ($this->type === 'discount_percent' && $this->max_discount) {
            $discount = min($discount, (float) $this->max_discount);
        }

        // Diskon tidak boleh lebih dari subtotal
        return min($discount, $subtotal);
    }

    /**
     * Pakai voucher
     */
    public function use(int $userId, ?int $transactionId = null, float $discountAmount = 0): VoucherUsage
    {
        // FIX: Wrap dalam database transaction
        return DB::transaction(function () use ($userId, $transactionId, $discountAmount) {
            $this->increment('usage_count');
            
            return $this->usages()->create([
                'user_id' => $userId,
                'transaction_id' => $transactionId,
                'discount_amount' => $discountAmount,
            ]);
        });
    }

    public function getStatusLabelAttribute(): string
    {
        if (!$this->is_active) return 'Nonaktif';
        if ($this->max_usage !== null && $this->usage_count >= $this->max_usage) return 'Habis';
        if ($this->valid_until && now()->gt($this->valid_until)) return 'Expired';
        return 'Aktif';
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'balance' => 'Saldo',
            'discount_fixed' => 'Diskon Tetap',
            'discount_percent' => 'Diskon Persen',
            default => $this->type,
        };
    }
}