@extends('layouts.app')

@section('content')
<div class="container py-4">

  <h1 class="mb-4">Dashboard</h1>

  {{-- Top KPIs --}}
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="text-muted small mb-1">Projects</div>
          <div class="display-6 fw-semibold">{{ $projectsCount }}</div>
          <a href="{{ route('projects.index') }}" class="small">Open projects</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="text-muted small mb-1">All Tasks</div>
          <div class="display-6 fw-semibold">{{ $allTasks }}</div>
          <a href="{{ route('tasks.index') }}" class="small">Open all tasks</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="text-muted small mb-1">My Tasks</div>
          <div class="display-6 fw-semibold">{{ $myTasksCount }}</div>
          <a href="{{ route('tasks.index', ['status' => 'in_progress']) }}" class="small">View my tasks</a>
        </div>
      </div>
    </div>
  </div>

  {{-- Finance --}}
  <div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
      <h5 class="mb-3">Finance</h5>

      <div class="row g-4 align-items-center">
        <div class="col-lg-3 col-md-6">
          <div class="text-muted small mb-1">Total Budget</div>
          <div class="h4 mb-0">{{ number_format($budgetTotal, 2) }}</div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="text-muted small mb-1">Total Spent</div>
          <div class="h4 mb-0 {{ $isOver ? 'text-danger' : '' }}">
            {{ number_format($spentTotal, 2) }}
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="text-muted small mb-1">Remaining</div>
          @if($isOver)
            <span class="badge bg-danger-subtle text-danger border border-danger">
              Over by {{ number_format($overAmount, 2) }}
            </span>
          @else
            <div class="h5 mb-0">{{ number_format($remaining, 2) }}</div>
          @endif
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="text-muted small mb-1">Progress</div>
          <div class="d-flex align-items-center gap-2">
            <div class="progress flex-grow-1" style="height: 10px;">
              <div
                class="progress-bar {{ $isOver ? 'bg-danger' : 'bg-success' }}"
                role="progressbar"
                style="width: {{ $pctCapped }}%;"
                aria-valuenow="{{ $pctCapped }}"
                aria-valuemin="0"
                aria-valuemax="100">
              </div>
            </div>
            <div class="small text-nowrap {{ $isOver ? 'text-danger' : '' }}">
              {{ $pctCapped }}%
            </div>
          </div>
          @if($isOver)
            <div class="small text-danger mt-1">Spending exceeds budget</div>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- Second row: Projects / My Tasks / Members --}}
  <div class="row g-3">

    {{-- Recent Projects --}}
    <div class="col-lg-6">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Recent Projects</h5>
            <a href="{{ route('projects.index') }}" class="small">Manage</a>
          </div>

          @if($recentProjects->isEmpty())
            <div class="text-muted">No projects yet.</div>
          @else
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>Project</th>
                    <th class="text-center" style="width:160px;">Progress</th>
                    <th class="text-end" style="width:120px;">Status</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($recentProjects as $p)
                    @php
                      $progress = $p->tasks_total > 0
                        ? (int) round(($p->tasks_done_count / $p->tasks_total) * 100)
                        : 0;
                      $status = $p->status ?? '';
                    @endphp
                    <tr>
                      <td>
                        <a href="{{ route('projects.show', $p) }}" class="fw-semibold">
                          {{ $p->name ?? $p->title }}
                        </a>
                      </td>
                      <td>
                        <div class="d-flex align-items-center gap-2">
                          <div class="progress flex-grow-1" style="height:8px;">
                            <div class="progress-bar" style="width: {{ $progress }}%;"></div>
                          </div>
                          <span class="small">{{ $progress }}%</span>
                        </div>
                      </td>
                      <td class="text-end">
                        @if($status === 'Completed')
                          <span class="badge bg-success">Completed</span>
                        @elseif($status === 'In Progress')
                          <span class="badge bg-primary">In Progress</span>
                        @elseif($status === 'On Hold')
                          <span class="badge bg-warning text-dark">On Hold</span>
                        @else
                          <span class="badge bg-secondary">{{ $status ?: '—' }}</span>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- My Tasks --}}
    <div class="col-lg-6">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">My Tasks</h5>
            <a href="{{ route('tasks.index') }}" class="small">Open all</a>
          </div>

          @if($myTasks->isEmpty())
            <div class="text-muted">You have no tasks assigned.</div>
          @else
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>Project</th>
                    <th class="text-end" style="width:130px;">Due</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($myTasks as $t)
                    @php
                      $isOverdue = $t->status !== 'done'
                        && $t->due_date
                        && \Illuminate\Support\Carbon::parse($t->due_date)->isPast();
                    @endphp
                    <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                      <td>
                        <a href="{{ route('tasks.show', $t) }}" class="fw-semibold">
                          {{ $t->title }}
                        </a>
                        <div class="small text-muted text-capitalize">{{ str_replace('_',' ', $t->status) }}</div>
                      </td>
                      <td>
                        @if($t->project)
                          <a href="{{ route('projects.show', $t->project) }}">
                            {{ $t->project->name ?? $t->project->title }}
                          </a>
                        @else
                          <span class="text-muted">—</span>
                        @endif
                      </td>
                      <td class="text-end">
                        {{ $t->due_date ? \Illuminate\Support\Carbon::parse($t->due_date)->format('Y-m-d') : '—' }}
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Members --}}
    <div class="col-lg-6">
      <div class="card h-100 shadow-sm border-0 mt-3">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Members</h5>
            <a href="{{ route('members.index') }}" class="small">Manage</a>
          </div>

          @if($members->isEmpty())
            <div class="text-muted">No members yet.</div>
          @else
            <ul class="list-group list-group-flush">
              @foreach($members as $m)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <div>
                    <span class="fw-semibold">{{ $m->name }}</span>
                    <span class="text-muted">— {{ $m->email }}</span>
                    @if($m->id === auth()->id())
                      <span class="badge bg-info-subtle text-info border border-info ms-2">It's you!</span>
                    @endif
                    @if(!empty($m->specialty))
                      <span class="badge bg-secondary ms-2">{{ $m->specialty }}</span>
                    @endif>
                  </div>
                  @if($m->is_admin)
                    <span class="badge bg-danger">Admin</span>
                  @else
                    <span class="badge bg-secondary">Member</span>
                  @endif
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>

  </div> {{-- /row --}}

</div>
@endsection
