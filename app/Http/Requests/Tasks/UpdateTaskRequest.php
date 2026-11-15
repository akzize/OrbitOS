<?php

namespace App\Http\Requests\Tasks;

use App\Enums\Priority;
use App\Models\Task;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * A status must come from the task's own space, so it cannot be sent together with a
     * move to another project.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Task $task */
        $task = $this->route('task');

        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'priority' => ['sometimes', 'nullable', Rule::enum(Priority::class)],
            'due_date' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'status_id' => [
                'sometimes', 'required', 'integer', 'prohibits:project_id',
                Rule::exists('statuses', 'id')->where('space_id', $task->space_id),
            ],
            'project_id' => [
                'sometimes', 'required', 'integer',
                Rule::exists('projects', 'id')->where('user_id', $this->user()->id)->whereNull('deleted_at'),
            ],
        ];
    }
}
