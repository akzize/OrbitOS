<?php

namespace App\Http\Requests\Reports;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDailyReportRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'content_md' => ['sometimes', 'nullable', 'string', 'max:100000'],
            'summary' => ['sometimes', 'nullable', 'string', 'max:255'],
            'energy' => ['sometimes', 'nullable', 'integer', 'between:1,5'],
        ];
    }
}
