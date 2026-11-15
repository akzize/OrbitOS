<?php

namespace App\Http\Controllers;

use App\Enums\StatusCategory;
use App\Http\Resources\TaskResource;
use App\Models\Status;
use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TodayController extends Controller
{
    /**
     * Show what matters today across every space: focus tasks, then overdue, due today and
     * in-progress work. Opening the page also makes sure today's report exists.
     */
    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        $today = $user->today();

        $user->dailyReports()->firstOrCreate(['date' => $today]);

        $inCategory = fn (StatusCategory $category) => fn (Builder $status) => $status->where('category', $category);

        $tasks = $user->tasks()
            ->listed($today)
            ->where(fn (Builder $query) => $query
                ->focusedOn($today)
                ->orWhere(fn (Builder $open) => $open
                    ->whereNull('done_at')
                    ->whereDoesntHave('status', $inCategory(StatusCategory::Cancelled))
                    ->where(fn (Builder $relevant) => $relevant
                        ->whereDate('due_date', '<=', $today)
                        ->orWhereHas('status', $inCategory(StatusCategory::InProgress)))))
            ->get();

        $sections = $tasks->groupBy(fn (Task $task): string => match (true) {
            (bool) $task->getAttribute('is_focus') => 'focus',
            $task->due_date !== null && $task->due_date->toDateString() < $today => 'overdue',
            $task->due_date !== null && $task->due_date->toDateString() === $today => 'due_today',
            default => 'in_progress',
        });

        $titles = ['focus' => 'Focus', 'overdue' => 'Overdue', 'due_today' => 'Due today', 'in_progress' => 'In progress'];

        return Inertia::render('today', [
            'date' => $today,
            'statuses' => Status::query()->ownedBy($user)->get(['id', 'space_id', 'name', 'category']),
            'sections' => collect($titles)->map(fn (string $title, string $key): array => [
                'key' => $key,
                'title' => $title,
                'tasks' => TaskResource::collection($sections->get($key, collect()))->resolve(),
            ])->values(),
        ]);
    }
}
