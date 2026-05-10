<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Banner extends Model
{
    protected $fillable = [
        'title', 'subtitle', 'image_path', 'link_url', 'button_text',
        'order', 'is_active', 'starts_at', 'ends_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    /**
     * Scope: active banners for display
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->orderBy('order');
    }

    /**
     * Status label accessor
     */
    public function getStatusLabelAttribute(): string
    {
        if (!$this->attributes['is_active'] ?? false) {
            return 'Nonaktif';
        }
        if ($this->ends_at && $this->ends_at < now()) {
            return 'Kadaluarsa';
        }
        if ($this->starts_at && $this->starts_at > now()) {
            return 'Terjadwal';
        }
        return 'Aktif';
    }

    /**
     * Full image URL accessor
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->attributes['image_path'] ?? null)) {
            return asset('images/placeholder.png');
        }
        
        $path = $this->attributes['image_path'];
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        return asset('storage/' . $path);
    }
}
