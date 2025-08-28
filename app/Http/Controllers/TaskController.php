<?php

namespace App\Http\Controllers;

use App\Models\{Project, Task, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

// Mailables
use App\Mail\TaskAssignedMail;

class TaskController extends Controller
{
    public function store(Request $r, Project $project)
    {
        Gate::authorize('view', $project);

        $data = $r->validate([
            'title'        => 'required|string|max:190',
            'status'       => 'required|in:todo,in_progress,done',
            'priority'     => 'required|in:low,medium,high',
            'assignee_id'  => 'nullable|exists:users,id',
            'due_date'     => 'nullable|date',
            'actual_cost'  => 'nullable|numeric|min:0',
        ]);

        $data['project_id'] = $project->id;

        $task = Task::create($data);

        // If an assignee exists, email them
        if (!empty($task->assignee_id)) {
            try {
                $assignee = User::find($task->assignee_id);
                if ($assignee) {
                    Mail::to($assignee->email)->queue(new TaskAssignedMail($task, $assignee));
                }
            } catch (\Throwable $e) {
                Log::warning('TaskAssignedMail (create) failed: '.$e->getMessage());
            }
        }

        return back()->with('ok', 'Task added');
    }

    public function update(Request $r, Project $project, Task $task)
    {
        Gate::authorize('view', $project);

        $data = $r->validate([
            'status'       => 'sometimes|in:todo,in_progress,done',
            'priority'     => 'sometimes|in:low,medium,high',
            'assignee_id'  => 'nullable|sometimes|exists:users,id',
            'due_date'     => 'nullable|sometimes|date',
            'actual_cost'  => 'nullable|sometimes|numeric|min:0',
        ]);

        $oldAssignee = $task->assignee_id;

        $task->update($data);

        // Notify new assignee if it changed
        if (array_key_exists('assignee_id', $data) && $task->assignee_id && $task->assignee_id != $oldAssignee) {
            try {
                $assignee = User::find($task->assignee_id);
                if ($assignee) {
                    Mail::to($assignee->email)->queue(new TaskAssignedMail($task, $assignee));
                }
            } catch (\Throwable $e) {
                Log::warning('TaskAssignedMail (update) failed: '.$e->getMessage());
            }
        }

        return back()->with('ok', 'Task updated');
    }

    public function destroy(Project $project, Task $task)
    {
        Gate::authorize('manage', $project);
        $task->delete();
        return back()->with('ok', 'Task deleted');
    }

    public function show(Project $project, Task $task)
    {
        $task->load(['comments.user']); // eager load
        return view('tasks.show', compact('project', 'task'));
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function index()
    {
        $tasks = \App\Models\Task::with('project')->latest()->get();
        return view('tasks.index', compact('tasks'));
    }
}
