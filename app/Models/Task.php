<?php

namespace App\Models;

use App\Enums\Priority;
use Carbon\CarbonInterface;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $space_id
 * @property int|null $project_id
 * @property int|null $parent_id
 * @property int|null $status_id
 * @property int|null $number
 * @property string $title
 * @property Priority|null $priority
 * @property CarbonInterface|null $start_date
 * @property CarbonInterface|null $due_date
 * @property CarbonInterface|null $started_at
 * @property CarbonInterface|null $done_at
 * @property int|null $estimate_minutes
 * @property string|null $next_action
 * @property string|null $waiting_on
 * @property float $position
 * @property CarbonInterface|null $archived_at
 * @property-read string|null $identifier
 */
#[Fillable([
    'title', 'priority', 'start_date', 'due_date', 'estimate_minutes', 'next_action', 'waiting_on',
    'position', 'archived_at',
])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Space, $this>
     */
    public function space(): BelongsTo
    {
        return $this->belongsTo(Space::class);
    }

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @return BelongsTo<Status, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    /**
     * @return BelongsTo<Task, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * @return HasMany<Task, $this>
     */
    public function subtasks(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /**
     * @return BelongsToMany<TaskType, $this>
     */
    public function types(): BelongsToMany
    {
        return $this->belongsToMany(TaskType::class);
    }

    /**
     * The human-readable ID such as "REP-42"; null for tasks without a project.
     *
     * @return Attribute<non-falsy-string|null, never>
     */
    protected function identifier(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->project_id !== null && $this->number !== null
            ? "{$this->project->key}-{$this->number}"
            : null);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'priority' => Priority::class,
            'start_date' => 'date',
            'due_date' => 'date',
            'started_at' => 'datetime',
            'done_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }
}
