<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\DailyReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The page for one calendar day of a user. Its task sections are computed, never stored.
 *
 * @property int $id
 * @property int $user_id
 * @property string $date "Y-m-d", kept as a plain string so lookups by day are exact on every database
 * @property string|null $content_md
 * @property string|null $summary
 * @property int|null $energy
 * @property CarbonInterface|null $wrapped_up_at
 */
#[Fillable(['date', 'content_md', 'summary', 'energy'])]
class DailyReport extends Model
{
    /** @use HasFactory<DailyReportFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'wrapped_up_at' => 'datetime',
        ];
    }
}
