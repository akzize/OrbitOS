<?php

namespace App\Http\Resources;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Task
 */
class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array. Expects tasks loaded through the "listed" scope,
     * which eager loads the project and the is_focus flag.
     *
     * @return array{id: int, identifier: string|null, title: string, priority: string|null, due_date: string|null, done_at: string|null, status_id: int|null, space_id: int|null, project_id: int|null, is_focus: bool}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'identifier' => $this->identifier,
            'title' => $this->title,
            'priority' => $this->priority?->value,
            'due_date' => $this->due_date?->toDateString(),
            'done_at' => $this->done_at?->toIso8601String(),
            'status_id' => $this->status_id,
            'space_id' => $this->space_id,
            'project_id' => $this->project_id,
            'is_focus' => (bool) $this->getAttribute('is_focus'),
        ];
    }
}
