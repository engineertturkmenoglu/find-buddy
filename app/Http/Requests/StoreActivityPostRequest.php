<?php

namespace App\Http\Requests;

use App\Models\Hobby;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreActivityPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'hobby_id' => ['required', 'exists:hobbies,id'],
            'custom_hobby_name' => [
                Rule::requiredIf(fn () => Hobby::where('id', $this->input('hobby_id'))->where('slug', 'diger')->exists()),
                'nullable',
                'string',
                'max:120',
            ],
            'city' => ['required', 'string', 'exists:cities,name'],
            'play_date' => ['required', 'date', 'after_or_equal:today'],
            'visible_to' => ['required', 'in:all,male,female'],
            'note' => ['nullable', 'string', 'max:280'],
        ];
    }
}
