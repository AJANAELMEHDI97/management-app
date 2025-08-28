<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // KPIs
        $projectsCount = Project::count();
        $allTasks      = Task::count();
        $myTasksCount  = Task::where('assignee_id', $user->id)->count();

        // Finance (global)
        $budgetTotal = (float) Project::sum('budget');
        $spentTotal  = (float) Task::sum('actual_cost');

        $overAmount  = max(0, $spentTotal - $budgetTotal);
        $remaining   = max(0, $budgetTotal - $spentTotal);

        $rawPct    = $budgetTotal > 0 ? ($spentTotal * 100 / $budgetTotal) : 0;
        $pctCapped = (int) round(min(100, $rawPct));
        $isOver    = $overAmount > 0;

        // Recent projects with progress (done/total)
        $recentProjects = Project::withCount([
            'tasks as tasks_total',
            'tasks as tasks_done_count' => function ($q) {
                $q->where('status', 'done');
            },
        ])
        ->latest()
        ->take(6)
        ->get();

        // My tasks (light list)
        $myTasks = Task::with('project')
            ->where('assignee_id', $user->id)
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END, due_date ASC')
            ->take(8)
            ->get();

        // Members (light list)
        $members = User::orderBy('name')->take(10)->get();

        return view('dashboard', compact(
            'projectsCount',
            'allTasks',
            'myTasksCount',
            'budgetTotal',
            'spentTotal',
            'remaining',
            'overAmount',
            'pctCapped',
            'isOver',
            'recentProjects',
            'myTasks',
            'members'
        ));
    }
}
