<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBuddyRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'activity_post_id' => ['required', 'exists:activity_posts,id'],
            'message' => ['nullable', 'string', 'max:280'],
        ];
    }
}
