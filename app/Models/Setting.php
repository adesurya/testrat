<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    public static function has($key)
    {
        return static::where('key', $key)->exists();
    }

    public static function get($key)
    {
        $get = static::where('key', $key)->first();

        if (static::has($key))
            return $get->value;

        return null;
    }

    public static function set($key, $value)
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
