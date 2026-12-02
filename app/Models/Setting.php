<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    // Default settings
    const DEFAULTS = [
        'shop_name' => 'Fynal Clean',
        'currency'  => 'Rp ',
        'tax_rate'  => '0',
    ];

    /**
     * Get a setting value, falling back to default if not present.
     */
    public static function get(string $key, ?string $default = null)
    {
        $row = static::where('key', $key)->first();
        if ($row) {
            return $row->value;
        }
        return $default ?? (static::DEFAULTS[$key] ?? null);
    }

    /**
     * Set a setting value (create or update).
     */
    public static function set(string $key, string $value): void
    {
        $row = static::where('key', $key)->first();
        if ($row) {
            $row->value = $value;
            $row->save();
        } else {
            static::create(['key' => $key, 'value' => $value]);
        }
    }

    /**
     * Get all settings as a keyed array (with defaults filled in).
     */
    public static function asArray(): array
    {
        $values = [];
        foreach (static::DEFAULTS as $key => $default) {
            $values[$key] = static::get($key, $default);
        }
        return $values;
    }
}
