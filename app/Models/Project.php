<?php

namespace App\Models;

use App\Concerns\OwnedByUser;
use App\Enums\ProjectStatus;
use Carbon\CarbonInterface;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property int $space_id
 * @property string $name
 * @property string $key
 * @property string|null $icon
 * @property string|null $color
 * @property ProjectStatus $status
 * @property CarbonInterface|null $start_date
 * @property CarbonInterface|null $due_date
 * @property string|null $hourly_rate
 * @property string|null $budget_hours
 * @property string|null $budget_amount
 * @property string|null $repository_url
 * @property string|null $production_url
 * @property string|null $staging_url
 * @property int $next_task_number
 * @property int $position
 * @property CarbonInterface|null $archived_at
 */
#[Fillable([
    'name', 'key', 'icon', 'color', 'status', 'start_date', 'due_date', 'hourly_rate', 'budget_hours',
    'budget_amount', 'repository_url', 'production_url', 'staging_url', 'position', 'archived_at',
])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, OwnedByUser, SoftDeletes;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => ProjectStatus::Active->value,
        'next_task_number' => 1,
    ];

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
     * @return HasMany<Task, $this>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'key';
    }

    /**
     * Reserve the next task number of the project. Call it inside a transaction: the row is
     * locked so two tasks never share a number.
     */
    public function takeNextTaskNumber(): int
    {
        $number = (int) self::query()->whereKey($this->id)->lockForUpdate()->value('next_task_number');

        self::query()->whereKey($this->id)->update(['next_task_number' => $number + 1]);

        return $number;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'start_date' => 'date',
            'due_date' => 'date',
            'hourly_rate' => 'decimal:2',
            'budget_hours' => 'decimal:2',
            'budget_amount' => 'decimal:2',
            'archived_at' => 'datetime',
        ];
    }
}
