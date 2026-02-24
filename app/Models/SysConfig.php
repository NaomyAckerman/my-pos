<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SysConfig extends Model
{
    protected $fillable = [
        'code',
        'value',
    ];

    protected $casts = [
        'value' => 'json',
    ];

    protected static function boot()
    {
        parent::boot();
        static::created(function () {
            Cache::forget('sys_configs');
        });

        static::updated(function () {
            Cache::forget('sys_configs');
        });

        static::deleted(function () {
            Cache::forget('sys_configs');
        });
    }

    public static function getValue($key, $default = null)
    {
        $configs = Cache::rememberForever('sys_configs', function () {
            return self::get()->keyBy('code');
        });

        return $configs[$key]->value ?? $default;
    }

    public static function setValue($code, $value)
    {
        return self::updateOrCreate(
            ['code' => $code],
            ['value' => $value]
        );
    }

    public static function removeValue($code)
    {
        return self::where('code', $code)->delete();
    }

    public static function allByKey()
    {
        return self::get()->keyBy('code');
    }
}
