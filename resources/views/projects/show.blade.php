@extends('layouts.app')

@section('content')
@php
  use Illuminate\Support\Carbon;

  $members  = $members  ?? collect();
  $eligible = $eligible ?? collect();
  $activity = $activity ?? collect();
  $status   = $status   ?? null;

  // Finance box numbers
  $budget    = (float)($project->budget ?? 0);
  $spent     = (float) \App\Models\Task::where('project_id', $project->id)->sum('actual_cost');
  $remaining = max(0, $budget - $spent);
  $overBy    = max(0, $spent - $budget);
  $pctRaw    = $budget > 0 ? ($spent * 100 / $budget) : 0;
  $pct       = (int) min(100, round($pctRaw));   // clamp bar + label to 100
  $over      = $spent > $budget;

  // Project overdue?
  $projectHasOverdue = \App\Models\Task::where('project_id', $project->id)
      ->where('status','!=','done')
      ->whereNotNull('due_date')
      ->whereDate('due_date','<', now())
      ->exists();
@endphp

<div class="container py-4">

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif
  @if(session('info'))
    <div class="alert alert-info">{{ session('info') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <div class="d-flex justify-content-between align-items-start mb-3">
    <div>
      <h2 class="mb-1">
        {{ $project->name ?? $project->title }}
        @if(($project->status ?? '') === 'Completed')
          <span class="badge bg-success align-middle">Completed</span>
        @elseif($projectHasOverdue)
          <span class="badge bg-danger align-middle">Overdue</span>
        @endif
      </h2>
      @if(!empty($project->description))
        <p class="text-muted mb-0">{{ $project->description }}</p>
      @endif
    </div>

    <div class="d-flex gap-2">
      @if(($project->status ?? '') !== 'Completed')
        <form method="POST" action="{{ route('projects.resolve', $project) }}"
              onsubmit="return confirm('Mark all tasks as Done and complete this project?')">
          @csrf
          <button class="btn btn-success">Resolve project</button>
        </form>
      @endif

      <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-secondary">Edit</a>
      <form method="POST" action="{{ route('projects.destroy', $project) }}"
            onsubmit="return confirm('Delete project?')">
        @csrf @method('DELETE')
        <button class="btn btn-danger">Delete</button>
      </form>
    </div>
  </div>

  {{-- TASKS CARD --}}
  <div class="card mb-4">
    <div class="card-body">

      <div class="d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Tasks</h4>
        <form method="GET" action="{{ route('projects.show', $project) }}" class="d-flex gap-2">
          <label class="col-form-label me-2">Status</label>
          <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="todo"        {{ $status==='todo'?'selected':'' }}>Todo</option>
            <option value="in_progress" {{ $status==='in_progress'?'selected':'' }}>In Progress</option>
            <option value="done"        {{ $status==='done'?'selected':'' }}>Done</option>
          </select>
        </form>
      </div>

      <hr>

      {{-- Create task --}}
      <form method="POST" action="{{ route('projects.tasks.store', $project) }}" class="row g-2 align-items-end mb-3">
        @csrf

        <div class="col-lg-3 col-md-6">
          <label class="form-label small">Title</label>
          <input type="text" name="title" class="form-control" placeholder="New task…" required>
        </div>

        <div class="col-lg-2 col-md-6">
          <label class="form-label small">Status</label>
          <select name="status" class="form-select">
            <option value="todo">Todo</option>
            <option value="in_progress">In progress</option>
            <option value="done">Done</option>
          </select>
        </div>

        <div class="col-lg-2 col-md-6">
          <label class="form-label small">Priority</label>
          <select name="priority" class="form-select">
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
          </select>
        </div>

        <div class="col-lg-2 col-md-6">
          <label class="form-label small">Assignee</label>
          <select name="assignee_id" class="form-select">
            <option value="">— assign —</option>
            @foreach($members as $m)
              <option value="{{ $m->id }}">{{ $m->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-lg-2 col-md-6">
          <label class="form-label small">Due date</label>
          <input type="date" name="due_date" class="form-control">
        </div>

        <div class="col-lg-1 col-md-6">
          <label class="form-label small">Cost</label>
          <input type="number" step="0.01" min="0" name="actual_cost" class="form-control">
        </div>

        <div class="col-lg-12">
          <button class="btn btn-primary">Add</button>
        </div>
      </form>

      {{-- Tasks table --}}
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
          <tr>
            <th>Title</th>
            <th style="width:160px">Status</th>
            <th style="width:160px">Priority</th>
            <th style="width:220px">Assignee</th>
            <th style="width:180px">Due</th>
            <th style="width:160px">Cost</th>
            <th>Files</th>
            <th class="text-end">Action</th>
          </tr>
          </thead>
          <tbody>
          @forelse($tasks as $t)
            @php
              $isOverdue = $t->status !== 'done'
                && $t->due_date
                && Carbon::parse($t->due_date)->isPast();
            @endphp
            <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
              <td>
                <a href="{{ route('tasks.show', $t) }}">{{ $t->title }}</a>
              </td>

              {{-- Status --}}
              <td>
                <form method="POST" action="{{ route('tasks.update', $t) }}">
                  @csrf @method('PUT')
                  <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="todo"        @selected($t->status==='todo')>Todo</option>
                    <option value="in_progress" @selected($t->status==='in_progress')>In Progress</option>
                    <option value="done"        @selected($t->status==='done')>Done</option>
                  </select>
                </form>
              </td>

              {{-- Priority --}}
              <td>
                <form method="POST" action="{{ route('tasks.update', $t) }}">
                  @csrf @method('PUT')
                  <select name="priority" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="low"    @selected($t->priority==='low')>Low</option>
                    <option value="medium" @selected($t->priority==='medium')>Medium</option>
                    <option value="high"   @selected($t->priority==='high')>High</option>
                  </select>
                </form>
              </td>

              {{-- Assignee --}}
              <td>
                <form method="POST" action="{{ route('tasks.update', $t) }}">
                  @csrf @method('PUT')
                  <select name="assignee_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">—</option>
                    @foreach($members as $m)
                      <option value="{{ $m->id }}" @selected((int)$t->assignee_id===(int)$m->id)>{{ $m->name }}</option>
                    @endforeach
                  </select>
                </form>
              </td>

              {{-- Due --}}
              <td>
                <form method="POST" action="{{ route('tasks.update', $t) }}">
                  @csrf @method('PUT')
                  <input type="date" name="due_date" class="form-control form-control-sm"
                         value="{{ $t->due_date ? Carbon::parse($t->due_date)->format('Y-m-d') : '' }}"
                         onchange="this.form.submit()">
                </form>
              </td>

              {{-- Cost --}}
              <td>
                <form method="POST" action="{{ route('tasks.update', $t) }}">
                  @csrf @method('PUT')
                  <input type="number" step="0.01" min="0" name="actual_cost" class="form-control form-control-sm"
                         value="{{ number_format((float)($t->actual_cost ?? 0), 2, '.', '') }}"
                         onblur="this.form.submit()">
                </form>
              </td>

              {{-- Files --}}
              <td>
                <form method="POST" action="{{ route('attachments.store', [$project, $t]) }}" enctype="multipart/form-data" class="d-flex gap-2">
                  @csrf
                  <input type="file" name="file" class="form-control form-control-sm" style="max-width:220px">
                  <button class="btn btn-sm btn-outline-secondary">Upload</button>
                </form>
                @php $atts = is_iterable($t->attachments ?? null) ? $t->attachments : collect(); @endphp
                @if($atts->count())
                  <div class="small text-muted mt-1">
                    @foreach($atts as $a)
                      <a href="{{ Storage::disk('public')->url($a->path ?? $a->attachment_path) }}" target="_blank">file</a>@if(!$loop->last), @endif
                    @endforeach
                  </div>
                @endif
              </td>

              <td class="text-end">
                <form method="POST" action="{{ route('tasks.destroy', $t) }}" onsubmit="return confirm('Delete task?');" class="d-inline">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-muted">No tasks yet.</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-2">{{ $tasks->links() }}</div>
    </div>
  </div>

  <div class="row g-3">
    {{-- Finance --}}
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5>Finance</h5>

          <div>Budget: <strong>{{ number_format($budget, 2) }}</strong></div>

          @if($over)
            <div>Spent:
              <strong class="text-danger">{{ number_format($spent, 2) }}</strong>
              <span class="badge text-bg-danger ms-1">Over by {{ number_format($overBy, 2) }}</span>
            </div>
          @else
            <div>Spent:
              <strong>{{ number_format($spent, 2) }}</strong>
              <span class="text-muted">— {{ number_format($remaining, 2) }} remaining</span>
            </div>
          @endif

          <div class="d-flex align-items-center gap-2 mt-2">
            <div class="progress flex-grow-1" style="height:10px;">
              <div class="progress-bar {{ $over ? 'bg-danger' : '' }}" role="progressbar" style="width: {{ $pct }}%"></div>
            </div>
            <div class="small">{{ $pct }}%</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Members --}}
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5>Members</h5>

          <ul class="list-unstyled mb-3">
            @forelse($members as $m)
              <li class="d-flex justify-content-between align-items-center">
                <span>{{ $m->name }} <span class="text-muted">— {{ $m->email ?? '' }}</span></span>
                <form action="{{ route('projects.removeMember', [$project, $m->id]) }}"
                      method="POST" onsubmit="return confirm('Remove this member from the project?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Remove</button>
                </form>
              </li>
            @empty
              <li class="text-muted">No members yet.</li>
            @endforelse
          </ul>

          <form method="POST" action="{{ route('projects.addMember', $project) }}">
            @csrf
            <label class="form-label">Add existing</label>
            <div class="input-group">
              <select name="user_id" class="form-select">
                <option value="">— choose —</option>
                @foreach($eligible as $u)
                  <option value="{{ $u->id }}">{{ $u->name }} — {{ $u->email }}</option>
                @endforeach
              </select>
              <button class="btn btn-primary">Add</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- Activity --}}
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5>Activity</h5>
          <ul class="list-unstyled mb-0">
            @forelse($activity as $log)
              <li class="mb-2">
                <small class="text-muted">{{ \Illuminate\Support\Carbon::parse($log->created_at)->diffForHumans() }}</small><br>
                {{ $log->description ?? 'Activity' }}
              </li>
            @empty
              <li class="text-muted">No activity yet.</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
