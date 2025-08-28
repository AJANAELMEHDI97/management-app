<?php

namespace App\Http\Controllers;

use App\Models\{Project, Task, User, Comment};
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    public function index()
    {
        $q      = request('q');
        $status = request('status');

        $projects = Project::query()
            ->when($q, fn ($x) => $x->where('name', 'like', "%{$q}%"))
            ->when($status, fn ($x) => $x->where('status', $status))
            ->latest()
            ->paginate(10);

        return view('projects.index', compact('projects', 'q', 'status'));
    }

    public function create()
    {
        Gate::authorize('create', Project::class);
        return view('projects.create');
    }

    public function store(Request $r)
    {
        Gate::authorize('create', Project::class);

        $data = $r->validate([
            'name'        => 'required|string|max:190',
            'client'      => 'nullable|string|max:190',
            'description' => 'nullable|string',
            'budget'      => 'nullable|numeric|min:0',
            'status'      => 'nullable|in:Planned,In Progress,Completed,On Hold',
        ]);

        $data['budget']     = (float)($data['budget'] ?? 0);
        $data['status']     = $data['status'] ?? 'Planned';
        $data['created_by'] = auth()->id();
        $data['owner_id']   = auth()->id();

        $project = Project::create(
            Arr::only($data, ['name','client','description','budget','status','created_by','owner_id'])
        );

        return redirect()->route('projects.show', $project)->with('ok', 'Project created.');
    }

    public function show(Request $r, Project $project)
    {
        Gate::authorize('view', $project);

        $status = $r->get('status');

        $tasksQuery = $project->tasks();
        if ($status) $tasksQuery->where('status', $status);
        $tasks = $tasksQuery->latest()->paginate(20);

        $members  = $project->members()->orderBy('name')->get();
        $eligible = User::whereNotIn('id', $members->pluck('id'))->orderBy('name')->get();

        // Activity: recent task updates...
        $taskUpdates = $project->tasks()
            ->latest('updated_at')->take(10)->get()
            ->map(function ($t) {
                return (object)[
                    'created_at'  => $t->updated_at,
                    'description' => "Task \"{$t->title}\" updated (status: {$t->status}, priority: {$t->priority})",
                ];
            });

        // ...and recent comments on any task in this project
        $taskComments = Comment::with(['user','task'])
            ->whereHas('task', fn($q) => $q->where('project_id', $project->id))
            ->latest()->take(10)->get()
            ->map(function ($c) {
                $u = $c->user->name ?? 'User';
                $t = $c->task->title ?? 'Task';
                return (object)[
                    'created_at'  => $c->created_at,
                    'description' => "{$u} commented on \"{$t}\"",
                ];
            });

        $activity = $taskUpdates->merge($taskComments)->sortByDesc('created_at')->values()->take(10);

        return view('projects.show', compact('project','tasks','members','eligible','activity','status'));
    }

    public function edit(Project $project)
    {
        Gate::authorize('update', $project);
        return view('projects.edit', compact('project'));
    }

    public function update(Request $r, Project $project)
    {
        Gate::authorize('update', $project);

        $data = $r->validate([
            'name'        => 'required|string|max:190',
            'client'      => 'nullable|string|max:190',
            'description' => 'nullable|string',
            'budget'      => 'nullable|numeric|min:0',
            'status'      => 'nullable|in:Planned,In Progress,Completed,On Hold',
        ]);

        $data['budget'] = (float)($data['budget'] ?? 0);

        $project->fill(Arr::only($data, ['name','client','description','budget','status']))->save();

        return redirect()->route('projects.show', $project)->with('ok', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        Gate::authorize('delete', $project);
        $project->delete();
        return redirect()->route('projects.index')->with('ok', 'Project deleted.');
    }

    public function addMember(Request $r, Project $project)
    {
        Gate::authorize('update', $project);

        $r->validate(['user_id' => 'required|exists:users,id']);
        $project->members()->syncWithoutDetaching([$r->integer('user_id')]);

        return back()->with('ok', 'Member added.');
    }

    public function removeMember(Project $project, User $user)
    {
        Gate::authorize('update', $project);
        $project->members()->detach($user->id);
        return back()->with('ok', 'Member removed from project.');
    }

    public function resolve(Project $project)
    {
        Gate::authorize('update', $project);

        $project->tasks()->update(['status' => 'done']);
        $project->update(['status' => 'Completed']);

        return back()->with('ok', 'Project resolved. All tasks marked as Done.');
    }
}
