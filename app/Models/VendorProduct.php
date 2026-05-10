<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorProduct extends Model
{
    protected $fillable = [
        'product_id',
        'vendor_name',
        'vendor_sku',
        'vendor_price',
        'vendor_status',
        'last_synced_at',
        'vendor_data',
    ];

    protected $casts = [
        'vendor_price' => 'decimal:2',
        'last_synced_at' => 'datetime',
        'vendor_data' => 'array',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function isActive(): bool
    {
        return $this->vendor_status === 'active';
    }
}
