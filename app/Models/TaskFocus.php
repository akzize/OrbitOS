<?php

namespace App\Models;

use Database\Factories\TaskFocusFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Marks a task as a focus of one calendar day. Focus is per day, so a task has one row per
 * day it was picked.
 *
 * @property int $id
 * @property int $task_id
 * @property string $date "Y-m-d", kept as a plain string so lookups by day are exact on every database
 */
#[Fillable(['date'])]
class TaskFocus extends Model
{
    /** @use HasFactory<TaskFocusFactory> */
    use HasFactory;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * @return BelongsTo<Task, $this>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
