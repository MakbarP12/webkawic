<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentMutation extends Model
{
    protected $fillable = [
        'provider',
        'mutation_id',
        'amount',
        'sender',
        'description',
        'status',
        'transaction_id',
        'mutation_date',
        'raw_data',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'mutation_date' => 'datetime',
        'raw_data' => 'array',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function isMatched(): bool
    {
        return $this->status === 'matched';
    }
}
