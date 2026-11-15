<?php

namespace App\Http\Controllers;

use App\Actions\Reports\SummarizeDay;
use App\Http\Requests\Reports\UpdateDailyReportRequest;
use App\Http\Resources\TaskResource;
use App\Models\Status;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DailyReportController extends Controller
{
    /**
     * Show the report of one day ("Y-m-d"). The task sections are computed from the tasks;
     * the written part is empty until something is saved for that day.
     */
    public function show(Request $request, string $date, SummarizeDay $summarizeDay): Response
    {
        $day = $this->parse($date);
        $user = $request->user();
        $summary = $summarizeDay->handle($user, $date);

        $titles = ['focus' => 'Focus', 'done' => 'Done', 'created' => 'Created'];

        return Inertia::render('reports/show', [
            'date' => $date,
            'previous' => $day->subDay()->toDateString(),
            'next' => $day->addDay()->toDateString(),
            'status' => $summary['status']->value,
            'report' => $user->dailyReports()->where('date', $date)->first(['content_md', 'summary', 'energy']),
            'statuses' => Status::query()->ownedBy($user)->get(['id', 'space_id', 'name', 'category']),
            'sections' => collect($titles)->map(fn (string $title, string $key): array => [
                'key' => $key,
                'title' => $title,
                'tasks' => TaskResource::collection($summary[$key])->resolve(),
            ])->values(),
        ]);
    }

    /**
     * Save the written part of the report of one day, creating the report if needed.
     */
    public function update(UpdateDailyReportRequest $request, string $date): RedirectResponse
    {
        $this->parse($date);

        $request->user()->dailyReports()->updateOrCreate(['date' => $date], $request->validated());

        return back();
    }

    /**
     * Turn the route's date into a day, or 404 for dates that do not exist (e.g. 2026-02-31).
     */
    private function parse(string $date): CarbonImmutable
    {
        [$year, $month, $day] = array_map(intval(...), explode('-', $date));

        abort_unless(checkdate($month, $day, $year), 404);

        return CarbonImmutable::createFromDate($year, $month, $day, 'UTC');
    }
}
