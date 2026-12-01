<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RespondBuddyRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (int) $this->route('buddyRequest')->receiver_id === (int) $this->user()->id;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'action' => ['required', 'in:accepted,rejected'],
        ];
    }
}
