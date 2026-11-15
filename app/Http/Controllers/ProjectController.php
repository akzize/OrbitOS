<?php

namespace App\Http\Controllers;

use App\Http\Requests\Projects\StoreProjectRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Space;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Create a project in the space.
     */
    public function store(StoreProjectRequest $request, Space $space): RedirectResponse
    {
        $project = $space->projects()->make($request->validated());
        $project->user()->associate($request->user());
        $project->position = (int) $space->projects()->max('position') + 1;
        $project->save();

        return to_route('projects.show', $project);
    }

    /**
     * Show the tasks of the project.
     */
    public function show(Request $request, Project $project): Response
    {
        return Inertia::render('tasks/index', [
            'scope' => [
                'type' => 'project',
                'title' => $project->name,
                'icon' => $project->icon,
                'space_id' => $project->space_id,
                'project_id' => $project->id,
            ],
            'statuses' => $project->space->statuses()->get(['id', 'space_id', 'name', 'category']),
            'tasks' => TaskResource::collection($project->tasks()->listed($request->user()->today())->get())->resolve(),
        ]);
    }
}
