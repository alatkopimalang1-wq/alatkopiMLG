<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    protected static function booted(): void
    {
        $clearCache = static function (): void {
            Cache::forget('alatkopimalang_settings');
            Cache::forget('inertia_shared_settings');
        };

        static::saved($clearCache);
        static::deleted($clearCache);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();
        if (! $setting) {
            return $default;
        }

        return $setting->value ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        if ($value === null) {
            static::where('key', $key)->delete();

            return;
        }

        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
