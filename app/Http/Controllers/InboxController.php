<?php

namespace App\Http\Controllers;

use App\Http\Resources\TaskResource;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InboxController extends Controller
{
    /**
     * Show the tasks that have no space or project yet.
     */
    public function __invoke(Request $request): Response
    {
        return Inertia::render('tasks/index', [
            'scope' => ['type' => 'inbox', 'title' => 'Inbox', 'icon' => '📥'],
            'statuses' => [],
            'tasks' => TaskResource::collection(
                $request->user()->tasks()->whereNull('space_id')->listed($request->user()->today())->get(),
            )->resolve(),
        ]);
    }
}
