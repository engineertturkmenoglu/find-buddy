<?php

namespace App\Http\Requests;

use App\Models\BuddyRequest;
use Illuminate\Foundation\Http\FormRequest;

class StoreFollowRequest extends FormRequest
{
    public function authorize(): bool
    {
        $followingId = (int) $this->input('following_id');
        $userId = (int) $this->user()->id;
        if ($followingId === $userId) {
            return false;
        }

        // Sadece en az bir kabul edilmiş eşleşmesi olan kullanıcıya takip isteği atılabilir
        return BuddyRequest::query()
            ->where('status', 'accepted')
            ->where(function ($q) use ($userId, $followingId) {
                $q->where(fn ($q2) => $q2->where('sender_id', $userId)->where('receiver_id', $followingId))
                    ->orWhere(fn ($q2) => $q2->where('sender_id', $followingId)->where('receiver_id', $userId));
            })
            ->exists();
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'following_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
