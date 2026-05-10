<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebConfig extends Model
{
    protected $fillable = [
        'key', 'value', 'type', 'group', 'label', 'description', 'order',
    ];

    /**
     * Get value by key (static)
     */
    public static function getValue(string $key, $default = null): ?string
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    /**
     * Set value by key
     */
    public static function setValue(string $key, ?string $value): void
    {
        static::where('key', $key)->update(['value' => $value]);
    }

    /**
     * Get all settings grouped
     */
    public static function allGrouped(): array
    {
        return static::orderBy('order')
            ->get()
            ->groupBy('group')
            ->toArray();
    }

    /**
     * Get all as key-value map (for frontend)
     */
    public static function allAsMap(): array
    {
        return static::pluck('value', 'key')->toArray();
    }

    /**
     * Get boolean value
     */
    public static function isEnabled(string $key): bool
    {
        $val = static::getValue($key, 'false');
        return in_array(strtolower($val), ['true', '1', 'yes', 'on']);
    }
}
