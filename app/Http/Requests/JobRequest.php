<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class JobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required'],
            'salary' => ['required'],
            'location' => ['required'],
            'schedule' => ['required', Rule::in(['Part Time', 'Full Time'])],
            'url' => ['required', 'active_url'],
            'tags' => ['nullable', 'regex:/^[A-Za-zА-Яа-я ,]+$/'],
        ];
    }

    public function jobAttributes (): array
    {
        $attributes = $this->validated();
        $attributes['featured'] = $this->has('featured');

        return Arr::except($attributes, ['tags']);
    }

    public function tags(): string|null
    {
        return $this->validated('tags');
    }
}
