<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return (bool) ($this->attributes['is_admin'] ?? false);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    /** Profil fotoğrafları (en fazla 5) */
    public function photos(): HasMany
    {
        return $this->hasMany(UserPhoto::class)->orderBy('sort_order');
    }

    /** İlk fotoğraf URL'i (avatar); yoksa null */
    public function firstPhotoUrl(): ?string
    {
        $first = $this->photos()->first();

        return $first ? $first->url() : null;
    }

    public function hobbies(): BelongsToMany
    {
        return $this->belongsToMany(Hobby::class)->withTimestamps();
    }

    public function sentRequests(): HasMany
    {
        return $this->hasMany(BuddyRequest::class, 'sender_id');
    }

    public function receivedRequests(): HasMany
    {
        return $this->hasMany(BuddyRequest::class, 'receiver_id');
    }

    public function activityPosts(): HasMany
    {
        return $this->hasMany(ActivityPost::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /** Takip ettiklerim (ben follower) */
    public function followings(): HasMany
    {
        return $this->hasMany(Follow::class, 'follower_id');
    }

    /** Beni takip edenler (ben following) */
    public function followers(): HasMany
    {
        return $this->hasMany(Follow::class, 'following_id');
    }

    /** Karşılıklı takip (takipleşen) kullanıcı ID'leri */
    public function mutualFollowIds(): array
    {
        $iFollow = $this->followings()->where('status', 'accepted')->pluck('following_id')->all();
        $followMe = $this->followers()->where('status', 'accepted')->pluck('follower_id')->all();

        return array_values(array_intersect($iFollow, $followMe));
    }
}
