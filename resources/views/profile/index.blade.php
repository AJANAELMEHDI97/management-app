@extends('layouts.app')

@section('title','Profile')
@section('breadcrumbs')Home / <strong>Profile</strong>@endsection

@section('content')
<div class="page-title">My Profile</div>
<div class="sub-muted">Manage your account and see your work at a glance.</div>

<div class="row">
  {{-- Left Column: Overview --}}
  <div class="col-md-6">
    <div class="card">
      <h3>Overview</h3>
      <p><strong>{{ $tasksTodo->count() }}</strong> todo</p>
      <p><strong>{{ $tasksIn->count() }}</strong> in progress</p>
      <p><strong>{{ $tasksDone->count() }}</strong> done</p>
    </div>

    <div class="card">
      <h3>My Projects</h3>
      @forelse($projects as $p)
        @php
          $total = $p->tasks_total;
          $done  = $p->tasks_done_count;
          $pct   = $total ? round($done / $total * 100) : 0;
        @endphp
        <div style="margin-bottom: 1rem">
          <a href="{{ route('projects.show', $p) }}" style="font-weight: 600">{{ $p->name }}</a>
          <span class="text-muted small">({{ $done }}/{{ $total }} done — {{ $pct }}%)</span>
          <div class="meta">— {{ $p->description }}</div>
          <div class="progress" style="margin-top: 0.5rem;">
            <div class="progress-bar fill" style="width:{{ $pct }}%"></div>
          </div>
        </div>
      @empty
        <div class="text-muted">No projects yet.</div>
      @endforelse
    </div>
  </div>

  {{-- Right Column: Update form and Tasks --}}
  <div class="col-md-6">
    <div class="card">
      <h3>Update Profile</h3>
      <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        <div class="field">
          <label>Name</label>
          <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="field">
          <label>Email</label>
          <input type="email" value="{{ $user->email }}" disabled>
          <small>Email is fixed for now.</small>
        </div>

        <div class="field">
          <label>Birthday</label>
          <input type="text" name="birthday" value="{{ old('birthday', $user->birthday ?? '') }}" placeholder="JJ / MM / AAAA">
        </div>

        <div class="field">
          <label>New password <small>(leave blank to keep current)</small></label>
          <input type="password" name="password">
        </div>

        <div class="field">
          <label>Confirm password</label>
          <input type="password" name="password_confirmation">
        </div>

        <div class="text-right">
          <button class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>

    <div class="card">
      <h3>My Recent Tasks</h3>
      @if($recentTasks->isEmpty())
        <p class="text-muted">No tasks yet.</p>
      @else
        <ul class="list-unstyled">
          @foreach($recentTasks as $task)
            <li>
              <strong>{{ ucfirst($task->status) }}</strong> — 
              <a href="{{ route('projects.show', $task->project) }}">{{ $task->project->name }}</a> / 
              {{ $task->title }}
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
</div>
@endsection
