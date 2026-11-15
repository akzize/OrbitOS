<?php

namespace App\Models;

use App\Concerns\OwnedByUser;
use App\Enums\SpaceColor;
use Carbon\CarbonInterface;
use Database\Factories\SpaceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $slug
 * @property string|null $icon
 * @property SpaceColor $color
 * @property string|null $description
 * @property string|null $default_hourly_rate
 * @property string $currency
 * @property bool $billable_by_default
 * @property int|null $weekly_hours_target
 * @property int $position
 * @property CarbonInterface|null $archived_at
 */
#[Fillable([
    'name', 'slug', 'icon', 'color', 'description', 'default_hourly_rate', 'currency',
    'billable_by_default', 'weekly_hours_target', 'position', 'archived_at',
])]
class Space extends Model
{
    /** @use HasFactory<SpaceFactory> */
    use HasFactory, OwnedByUser, SoftDeletes;

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Status, $this>
     */
    public function statuses(): HasMany
    {
        return $this->hasMany(Status::class)->orderBy('position');
    }

    /**
     * @return HasMany<TaskType, $this>
     */
    public function taskTypes(): HasMany
    {
        return $this->hasMany(TaskType::class)->orderBy('position');
    }

    /**
     * @return HasMany<Project, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * @return HasMany<Task, $this>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'color' => SpaceColor::class,
            'default_hourly_rate' => 'decimal:2',
            'billable_by_default' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }
}
