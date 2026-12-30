<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSetting extends Model
{
    protected $fillable = ['currency'];

    public static function current(): self
    {
        return self::firstOrCreate([], ['currency' => 'COP']);
    }
}
