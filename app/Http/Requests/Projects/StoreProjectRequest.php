<?php

namespace App\Http\Requests\Projects;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('key'))) {
            $this->merge(['key' => Str::upper(trim($this->input('key')))]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'key' => [
                'required', 'string', 'regex:/^[A-Z][A-Z0-9]{1,5}$/',
                Rule::unique('projects', 'key')->where('user_id', $this->user()->id),
            ],
            'icon' => ['nullable', 'string', 'max:16'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'key.regex' => __('The key must be 2 to 6 letters or digits and start with a letter.'),
            'key.unique' => __('Another project already uses this key.'),
        ];
    }
}
