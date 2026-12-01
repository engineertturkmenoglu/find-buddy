<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivityPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'hobby_id',
        'custom_hobby_name',
        'city',
        'play_date',
        'status',
        'visible_to',
        'note',
    ];

    /** İlan listesinde gösterilecek kategori adı (Diğer seçildiyse özel isim) */
    public function hobbyDisplayName(): string
    {
        if ($this->custom_hobby_name && $this->relationLoaded('hobby') && $this->hobby?->slug === 'diger') {
            return $this->custom_hobby_name;
        }

        return $this->hobby?->name ?? '';
    }

    protected function casts(): array
    {
        return [
            'play_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hobby(): BelongsTo
    {
        return $this->belongsTo(Hobby::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(BuddyRequest::class);
    }
}
