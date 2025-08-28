@extends('layouts.app')

@section('content')
@php
  use Illuminate\Support\Carbon;

  $user = auth()->user();

  // Simple overview numbers (keep light; adjust if you have dedicated relationships)
  $projectsCount    = \App\Models\Project::count();
  $recentTasksCount = \App\Models\Task::where('created_at', '>=', now()->subDays(30))->count();
  $todayHuman       = now()->format('M d'); // e.g. "Aug 28"
@endphp

<div class="container py-4">

  @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <div class="row g-4">
    {{-- Overview --}}
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-3">Overview</h5>

          <div class="row text-center">
            <div class="col-4">
              <div class="display-6">{{ $projectsCount }}</div>
              <div class="text-muted">Projects</div>
            </div>
            <div class="col-4">
              <div class="display-6">{{ $recentTasksCount }}</div>
              <div class="text-muted">Recent Tasks</div>
            </div>
            <div class="col-4">
              <div class="display-6">{{ $todayHuman }}</div>
              <div class="text-muted">Today</div>
            </div>
          </div>

          <hr>

          <h6 class="mb-2">My Projects</h6>
          @php
            // Show projects the user is a member of or creator of (adjust to your app rules)
            $myProjects = \App\Models\Project::query()
              ->where('created_by', $user->id)
              ->orWhereHas('members', fn($q)=>$q->where('users.id', $user->id))
              ->orderBy('created_at', 'desc')
              ->take(8)
              ->get();
          @endphp

          @forelse($myProjects as $p)
            <div class="d-flex justify-content-between align-items-center border-top py-2">
              <a href="{{ route('projects.show', $p) }}">{{ $p->name ?? $p->title }}</a>
              <span class="badge {{ ($p->status ?? '')==='Completed' ? 'bg-success' : 'bg-secondary' }}">
                {{ $p->status ?? '—' }}
              </span>
            </div>
          @empty
            <div class="text-muted">No projects yet.</div>
          @endforelse

          <div class="mt-3 d-flex gap-2">
            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm">All Projects</a>
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">All Tasks</a>
          </div>

        </div>
      </div>
    </div>

    {{-- Update profile --}}
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-3">Update profile</h5>

          <form method="POST" action="{{ route('profile.update') }}">
            @csrf

            {{-- Name --}}
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control"
                     value="{{ old('name', $user->name) }}" required>
            </div>

            {{-- Email (not editable, as in your UI) --}}
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" value="{{ $user->email }}" disabled>
              <div class="form-text">Email is fixed for now.</div>
            </div>

            {{-- Birthday (DATE input needs YYYY-MM-DD) --}}
            <div class="mb-3">
              <label class="form-label">Birthday</label>
              <input type="date" name="birthday" class="form-control"
                     value="{{ old('birthday', optional($user->birthday)->format('Y-m-d')) }}">
            </div>

            {{-- New password --}}
            <div class="mb-3">
              <label class="form-label">New password</label>
              <input type="password" name="password" class="form-control"
                     placeholder="Leave blank to keep current">
            </div>

            <div class="mb-3">
              <label class="form-label">Confirm password</label>
              <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button class="btn btn-primary w-100">Save changes</button>
          </form>

          {{-- Optional: show birthday if set --}}
          @if($user->birthday)
            <div class="text-muted small mt-3">
              Birthday on: <strong>{{ $user->birthday->isoFormat('LL') }}</strong>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
