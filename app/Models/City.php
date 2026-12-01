<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = ['name', 'sort_order'];

    public static function namesForSelect(): array
    {
        return static::query()->orderBy('sort_order')->orderBy('name')->pluck('name', 'name')->all();
    }
}
