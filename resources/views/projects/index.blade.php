@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Projects</h1>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">Create Project</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                <tr>
                    <th>Title</th>
                    <th>Client</th>
                    <th>Status</th>
                    <th>Budget</th>
                    <th style="width:220px">Progress</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($projects as $project)
                    @php
                        $rowClass = '';
                        if (($project->status ?? '') === 'Completed') {
                            $rowClass = 'table-success';
                        } elseif ($project->has_overdue) {
                            $rowClass = 'table-danger';
                        }
                    @endphp
                    <tr class="{{ $rowClass }}">
                        <td>
                            <a href="{{ route('projects.show', $project) }}">
                                {{ $project->name ?? $project->title }}
                            </a>
                        </td>
                        <td>{{ $project->client }}</td>
                        <td>{{ $project->status }}</td>
                        <td>{{ number_format((float)($project->budget ?? 0), 2) }}</td>
                        <td>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar" role="progressbar"
                                     style="width: {{ $project->progress }}%"></div>
                            </div>
                            <small class="text-muted">{{ $project->progress }}%</small>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-secondary">Open</a>
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete project?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted text-center">No projects.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $projects->links() }}
    </div>
</div>
@endsection
