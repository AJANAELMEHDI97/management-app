@extends('layouts.app')

@section('content')
@php
  // Expect these variables from DashboardController:
  // $projectsCount, $allTasksCount, $myTasksCount
  // $totalBudget, $totalSpent
  // $recentProjects (collection with ->name, ->status, ->progress_pct, ->id)
  // $myTasks (collection with ->title, ->due_date, ->project, ->status)
  // $members (collection of latest users with ->name, ->email, ->role, ->specialty)
  $remaining = max(0, ($totalBudget ?? 0) - ($totalSpent ?? 0));
  $overBy    = max(0, ($totalSpent ?? 0) - ($totalBudget ?? 0));
  $pct       = ($totalBudget ?? 0) > 0 ? min(100, (int)round(($totalSpent * 100) / $totalBudget)) : 0;
@endphp

<div class="container py-4" style="max-width: 1200px;">
  <h1 class="mb-4 fw-semibold">Dashboard</h1>

  {{-- Top KPIs --}}
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="text-muted small mb-1">Projects</div>
          <div class="display-6">{{ $projectsCount }}</div>
          <a href="{{ route('projects.index') }}" class="small">Open projects</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="text-muted small mb-1">All Tasks</div>
          <div class="display-6">{{ $allTasksCount }}</div>
          <a href="{{ route('tasks.index') }}" class="small">Open all tasks</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="text-muted small mb-1">My Tasks</div>
          <div class="display-6">{{ $myTasksCount }}</div>
          <a href="{{ route('tasks.index', ['assignee'=>auth()->id()]) }}" class="small">View my tasks</a>
        </div>
      </div>
    </div>
  </div>

  {{-- Finance --}}
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <h5 class="mb-3">Finance</h5>
      <div class="row align-items-center">
        <div class="col-md-3 mb-3 mb-md-0">
          <div class="text-muted small">Total Budget</div>
          <div class="h4 mb-0">{{ number_format($totalBudget, 2) }}</div>
        </div>
        <div class="col-md-3 mb-3 mb-md-0">
          <div class="text-muted small">Total Spent</div>
          <div class="h4 mb-0 text-danger">{{ number_format($totalSpent, 2) }}</div>
        </div>
        <div class="col-md-3 mb-3 mb-md-0">
          <div class="text-muted small">Remaining</div>
          @if($overBy > 0)
            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Over by {{ number_format($overBy, 2) }}</span>
          @else
            <div class="h5 mb-0">{{ number_format($remaining, 2) }}</div>
          @endif
        </div>
        <div class="col-md-3">
          <div class="text-muted small mb-1">Progress</div>
          <div class="progress" style="height:10px;">
            <div class="progress-bar @if($overBy>0) bg-danger @endif" role="progressbar" style="width: {{ $pct }}%"></div>
          </div>
          @if($overBy > 0)
            <div class="small text-danger mt-1">Spending exceeds budget</div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="row g-3">
    {{-- Recent Projects --}}
    <div class="col-lg-7">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Recent Projects</h5>
            <a class="small" href="{{ route('projects.index') }}">Manage</a>
          </div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>Project</th>
                  <th style="width:180px;">Progress</th>
                  <th style="width:140px;">Status</th>
                </tr>
              </thead>
              <tbody>
              @forelse($recentProjects as $p)
                <tr>
                  <td><a href="{{ route('projects.show',$p) }}">{{ $p->name }}</a></td>
                  <td>
                    <div class="progress" style="height:8px;">
                      <div class="progress-bar" style="width: {{ (int)($p->progress_pct ?? 0) }}%"></div>
                    </div>
                  </td>
                  <td>
                    @php $st=$p->status; @endphp
                    <span class="badge
                      @if($st==='Completed') bg-success
                      @elseif($st==='In Progress') bg-primary
                      @elseif($st==='On Hold') bg-warning text-dark
                      @else bg-secondary @endif">
                      {{ $st }}
                    </span>
                  </td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-muted">No projects yet.</td></tr>
              @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    {{-- My Tasks --}}
    <div class="col-lg-5">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">My Tasks</h5>
            <a class="small" href="{{ route('tasks.index') }}">Open all</a>
          </div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>Title</th>
                  <th>Project</th>
                  <th style="width:120px;">Due</th>
                </tr>
              </thead>
              <tbody>
              @forelse($myTasks as $t)
                <tr>
                  <td><a href="{{ route('tasks.show',$t) }}">{{ $t->title }}</a></td>
                  <td>
                    @if($t->project)
                      <a href="{{ route('projects.show',$t->project) }}">{{ $t->project->name }}</a>
                    @endif
                  </td>
                  <td>{{ $t->due_date ? \Illuminate\Support\Carbon::parse($t->due_date)->format('Y-m-d') : '—' }}</td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-muted">No tasks.</td></tr>
              @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Members --}}
  <div class="card border-0 shadow-sm mt-3">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Members</h5>
        <a class="small" href="{{ route('members.index') }}">Manage</a>
      </div>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th style="width:120px;">Role</th>
              <th style="width:160px;">Specialty</th>
            </tr>
          </thead>
          <tbody>
          @forelse($members as $u)
            <tr>
              <td>
                {{ $u->name }}
                @if($u->id === auth()->id())
                  <span class="badge bg-info-subtle text-info border border-info-subtle ms-1">It’s you!</span>
                @endif
              </td>
              <td>{{ $u->email }}</td>
              <td>
                <span class="badge {{ $u->isAdmin() ? 'bg-danger' : 'bg-secondary' }}">
                  {{ $u->isAdmin() ? 'Admin' : 'Member' }}
                </span>
              </td>
              <td>
                @if($u->specialty)
                  <span class="badge bg-dark-subtle text-dark border">{{ $u->specialty }}</span>
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-muted">No members yet.</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
