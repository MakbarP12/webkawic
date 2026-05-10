<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    protected $fillable = [
        'vendor_name',
        'total_synced',
        'total_updated',
        'total_errors',
        'status',
        'error_message',
        'details',
    ];

    protected $casts = [
        'details' => 'array',
    ];

    public function scopeLatestRun($query, ?string $vendor = null)
    {
        if ($vendor) {
            $query->where('vendor_name', $vendor);
        }
        return $query->latest()->first();
    }
}
