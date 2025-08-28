@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">All Tasks</h1>

    <form method="GET" class="row g-3 align-items-end mb-3">
        <div class="col-md-5">
            <label class="form-label">Search</label>
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Title contains…">
        </div>

        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Any</option>
                @foreach(['todo'=>'Todo','in_progress'=>'In progress','done'=>'Done'] as $k=>$v)
                    <option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-select">
                <option value="">Any</option>
                @foreach(['low'=>'Low','medium'=>'Medium','high'=>'High'] as $k=>$v)
                    <option value="{{ $k }}" @selected(($filters['priority'] ?? '') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-1 text-center">
            <div class="form-check mt-4">
                <input class="form-check-input" type="checkbox" name="all" value="1" id="allCheck" {{ !empty($filters['all']) ? 'checked' : '' }}>
                <label class="form-check-label" for="allCheck">Show all</label>
            </div>
        </div>

        <div class="col-12 text-end">
            <button class="btn btn-primary">Filter</button>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Project</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($tasks as $t)
                        <tr>
                            <td>{{ $t->title }}</td>
                            <td>
                                @php $s=$t->status; @endphp
                                <span class="badge
                                  {{ $s==='done'?'bg-success':($s==='in_progress'?'bg-info text-dark':'bg-secondary') }}">
                                  {{ ucfirst(str_replace('_',' ', $s)) }}
                                </span>
                            </td>
                            <td>
                                @php $p=$t->priority; @endphp
                                <span class="badge
                                  {{ $p==='high'?'bg-danger':($p==='medium'?'bg-warning text-dark':'bg-secondary') }}">
                                  {{ ucfirst($p) }}
                                </span>
                            </td>
                            <td>{{ $t->due_date ? \Illuminate\Support\Carbon::parse($t->due_date)->format('Y-m-d H:i:s') : '—' }}</td>
                            <td>
                                @if($t->project)
                                    <a href="{{ route('projects.show', $t->project) }}">
                                        {{ $t->project->title ?? $t->project->name ?? 'Project' }}
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('tasks.show', $t) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No tasks found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if(method_exists($tasks,'links'))
            <div class="card-footer bg-white">{{ $tasks->links() }}</div>
        @endif
    </div>
</div>
@endsection
