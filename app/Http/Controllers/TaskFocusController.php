<?php

namespace App\Http\Controllers;

use App\Actions\Tasks\ToggleTaskFocus;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskFocusController extends Controller
{
    /**
     * Toggle whether the task is one of the user's focus tasks for today.
     */
    public function __invoke(Request $request, Task $task, ToggleTaskFocus $toggleTaskFocus): RedirectResponse
    {
        $toggleTaskFocus->handle($task, $request->user()->today());

        return back();
    }
}
