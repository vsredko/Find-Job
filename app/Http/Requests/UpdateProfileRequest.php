<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'employer' => ['required'],
            'logo' => ['nullable', File::types(['png', 'jpg', 'jpeg', 'webp'])],
        ];
    }

    public function userAttributes(): array
    {
        return $this->safe(['name', 'email']);
    }

    public function employerAttributes(): array
    {
        $attributes = [];
        $attributes['name'] = $this->validated('employer');

        if($this->hasFile('logo')) {
            $attributes['logo'] = $this->validated(['logo']);

            return $attributes;
        }

        return $attributes;
    }
}
