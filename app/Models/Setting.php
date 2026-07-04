<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'k';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['k', 'v'];

    public static function get(string $key, string $default = ''): string
    {
        return static::query()->where('k', $key)->value('v') ?? $default;
    }

    public static function put(string $key, string $value): void
    {
        static::updateOrCreate(['k' => $key], ['v' => $value]);
    }
}
