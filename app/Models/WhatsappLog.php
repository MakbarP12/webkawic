<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappLog extends Model
{
    protected $fillable = [
        'phone',
        'message',
        'status',
        'provider',
        'reference_type',
        'reference_id',
        'response_data',
    ];

    protected $casts = [
        'response_data' => 'array',
    ];

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
