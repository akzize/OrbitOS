<?php

namespace App\Http\Controllers;

use App\Actions\Spaces\CreateSpace;
use App\Http\Requests\Spaces\StoreSpaceRequest;
use App\Http\Resources\TaskResource;
use App\Models\Space;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SpaceController extends Controller
{
    /**
     * Create a space with its default statuses and task types.
     */
    public function store(StoreSpaceRequest $request, CreateSpace $createSpace): RedirectResponse
    {
        $space = $createSpace->handle($request->user(), $request->validated());

        return to_route('spaces.show', $space);
    }

    /**
     * Show every task of the space, across its projects.
     */
    public function show(Request $request, Space $space): Response
    {
        return Inertia::render('tasks/index', [
            'scope' => [
                'type' => 'space',
                'title' => $space->name,
                'icon' => $space->icon,
                'space_id' => $space->id,
            ],
            'statuses' => $space->statuses()->get(['id', 'space_id', 'name', 'category']),
            'tasks' => TaskResource::collection($space->tasks()->listed($request->user()->today())->get())->resolve(),
        ]);
    }
}
