<?php

namespace App\Http\Middleware;

use App\Models\Project;
use App\Models\Space;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $request->user(),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'spaces' => fn (): array => $this->spaces($request),
            'today' => fn (): ?string => $request->user()?->today(),
        ];
    }

    /**
     * The user's active spaces with their active projects, for the sidebar and the project pickers.
     *
     * @return array<int, array{id: int, name: string, slug: string, icon: string|null, color: string, projects: array<int, array{id: int, name: string, key: string, icon: string|null}>}>
     */
    private function spaces(Request $request): array
    {
        if ($request->user() === null) {
            return [];
        }

        return $request->user()->spaces()
            ->whereNull('archived_at')
            ->orderBy('position')
            ->with(['projects' => fn (HasMany $projects) => $projects->whereNull('archived_at')->orderBy('position')])
            ->get()
            ->map(fn (Space $space): array => [
                'id' => $space->id,
                'name' => $space->name,
                'slug' => $space->slug,
                'icon' => $space->icon,
                'color' => $space->color->value,
                'projects' => $space->projects->map(fn (Project $project): array => [
                    'id' => $project->id,
                    'name' => $project->name,
                    'key' => $project->key,
                    'icon' => $project->icon,
                ])->values()->all(),
            ])
            ->values()
            ->all();
    }
}
