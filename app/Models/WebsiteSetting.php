<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'label',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::query()->where('key', $key)->value('value');

        return $value !== null && $value !== '' ? $value : $default;
    }

    public static function set(string $key, ?string $value, ?string $label = null): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'label' => $label],
        );
    }

    public static function map(): array
    {
        return static::query()->pluck('value', 'key')->toArray();
    }
}
