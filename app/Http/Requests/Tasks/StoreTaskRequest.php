<?php

namespace App\Http\Requests\Tasks;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $ownedByUser = fn (string $table) => Rule::exists($table, 'id')
            ->where('user_id', $this->user()->id)
            ->whereNull('deleted_at');

        return [
            'title' => ['required', 'string', 'max:255'],
            'project_id' => ['nullable', 'integer', $ownedByUser('projects')],
            'space_id' => ['nullable', 'integer', $ownedByUser('spaces')],
        ];
    }
}
