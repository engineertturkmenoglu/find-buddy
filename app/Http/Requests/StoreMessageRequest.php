<?php

namespace App\Http\Requests;

use App\Models\BuddyRequest;
use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $match = BuddyRequest::query()->find($this->input('buddy_request_id'));

        if (! $match || $match->status !== 'accepted') {
            return false;
        }

        $userId = (int) $this->user()->id;

        return in_array($userId, [(int) $match->sender_id, (int) $match->receiver_id], true);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'buddy_request_id' => ['required', 'exists:buddy_requests,id'],
            'body' => ['required', 'string', 'max:600'],
        ];
    }
}
