<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Complaint extends Model
{
    protected $fillable = [
        'reporter_id',
        'reported_user_id',
        'buddy_request_id',
        'description',
        'screenshot_path',
        'status',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function buddyRequest(): BelongsTo
    {
        return $this->belongsTo(BuddyRequest::class);
    }

    public function screenshotUrl(): ?string
    {
        return $this->screenshot_path
            ? Storage::disk('public')->url($this->screenshot_path)
            : null;
    }
}
