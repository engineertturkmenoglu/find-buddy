<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPhoto extends Model
{
    protected $fillable = ['user_id', 'path', 'sort_order'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Tam URL (storage link üzerinden; sayfa ile aynı host) */
    public function url(): string
    {
        return asset('storage/' . ltrim($this->path, '/'));
    }
}
