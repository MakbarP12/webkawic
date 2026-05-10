<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountData extends Model
{
    protected $table = 'account_data';

    protected $fillable = [
    'product_id',
    'email',          // ← TAMBAH INI
    'password',       // ← TAMBAH INI
    'source_batch_code',
    'source_line_number',
    'delivery_file_name',
    'delivery_status',
    'delivered_at',
    'additional_info',
    'is_sold',
    'transaction_id',
];

    protected $casts = [
        'is_sold' => 'boolean',
        'delivered_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function isAvailable(): bool
    {
        return !$this->is_sold && $this->delivery_status === 'pending';
    }

    public function isPending(): bool
    {
        return $this->delivery_status === 'pending';
    }

    public function isSent(): bool
    {
        return $this->delivery_status === 'sent';
    }

    public function isFailed(): bool
    {
        return $this->delivery_status === 'failed';
    }
}