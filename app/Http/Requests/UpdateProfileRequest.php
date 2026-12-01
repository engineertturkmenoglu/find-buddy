<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
        $user = $this->user();
        $currentCount = $user->photos()->count();
        $removeCount = is_array($this->input('remove_photos')) ? count($this->input('remove_photos')) : 0;
        $slots = 5 - $currentCount + $removeCount;

        return [
            'city' => ['required', 'string', 'exists:cities,name'],
            'skill_level' => ['required', 'in:beginner,intermediate,advanced'],
            'gender' => ['nullable', 'in:male,female'],
            'bio' => ['nullable', 'string', 'max:500'],
            'availability' => ['nullable', 'string', 'max:200'],
            'is_premium' => ['nullable', 'boolean'],
            'hobbies' => ['required', 'array', 'min:1'],
            'hobbies.*' => ['exists:hobbies,id'],
            'photos' => ['nullable', 'array', 'max:' . max(0, $slots)],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['exists:user_photos,id'],
        ];
    }
}
