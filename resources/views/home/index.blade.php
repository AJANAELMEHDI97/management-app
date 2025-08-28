@extends('layouts.app')

@section('content')
  <div class="page-title">Welcome, {{ $user->name }}</div>
  <div class="sub-muted">Here’s your snapshot across projects.</div>

  <div class="row">
    {{-- Left: Projects --}}
    <div class="col-md-7">
      <div class="card">
        <div class="section-title">Your Projects</div>

        @forelse($projects as $p)
          @php
            $total = $p->tasks_total;
            $done  = $p->tasks_done_count;
            $pct   = $total ? round($done/$total*100) : 0;
          @endphp
          <div class="tile">
            <div class="clearfix">
              <div class="pull-left">
                <a href="{{ route('projects.show',$p) }}" style="font-weight:700">{{ $p->name }}</a>
                <span class="label label-default" style="margin-left:8px">{{ $done }}/{{ $total }} done ({{ $pct }}%)</span>
                <div class="meta">— {{ $p->description }}</div>
              </div>
              <div class="pull-right tiny">
                Budget: <strong>{{ number_format($p->budget,2) }}</strong>
              </div>
            </div>
            <div class="progress" style="margin-top:8px">
              <div class="progress-bar" style="width:{{ $pct }}%"></div>
            </div>
          </div>
        @empty
          <p class="text-muted">No projects yet.</p>
        @endforelse

        <a href="{{ route('projects.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> New Project</a>
      </div>
    </div>

    {{-- Right: Task status columns --}}
    <div class="col-md-5">
      <div class="card">
        <div class="section-title">To-do</div>
        @forelse($tasksTodo as $t)
          <div class="meta" style="margin-bottom:6px">
            <span class="badge badge-status-todo">todo</span>
            <a href="{{ route('projects.show',$t->project) }}">{{ $t->project->name }}</a> — {{ $t->title }}
          </div>
        @empty
          <div class="text-muted tiny">Nothing to do.</div>
        @endforelse
      </div>

      <div class="card">
        <div class="section-title">In Progress</div>
        @forelse($tasksIn as $t)
          <div class="meta" style="margin-bottom:6px">
            <span class="badge badge-status-inprogress">in progress</span>
            <a href="{{ route('projects.show',$t->project) }}">{{ $t->project->name }}</a> — {{ $t->title }}
          </div>
        @empty
          <div class="text-muted tiny">No tasks in progress.</div>
        @endforelse
      </div>

      <div class="card">
        <div class="section-title">Done</div>
        @forelse($tasksDone as $t)
          <div class="meta" style="margin-bottom:6px">
            <span class="badge badge-status-done">done</span>
            <a href="{{ route('projects.show',$t->project) }}">{{ $t->project->name }}</a> — {{ $t->title }}
          </div>
        @empty
          <div class="text-muted tiny">Nothing done yet.</div>
        @endforelse
      </div>
    </div>
  </div>
@endsection
