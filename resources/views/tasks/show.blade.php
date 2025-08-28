@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h1 class="mb-4">Task Details</h1>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h3 class="h5 mb-1">{{ $task->title }}</h3>
            <div class="text-muted small">
                Due: {{ $task->due_date ? \Illuminate\Support\Carbon::parse($task->due_date)->format('Y-m-d H:i:s') : '—' }}
                · Project:
                @if($task->project)
                    <a href="{{ route('projects.show', $task->project) }}">
                        {{ $task->project->title ?? $task->project->name }}
                    </a>
                @else
                    <span class="text-muted">N/A</span>
                @endif
            </div>
            <p class="text-muted mb-1">
              Created by: <strong>{{ optional($task->creator)->name ?? '—' }}</strong>
            </p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h3 class="h6 mb-3">Comments</h3>

            <form action="{{ route('comments.store', $task) }}" method="POST" enctype="multipart/form-data" class="mb-3">
                @csrf
                <textarea name="content" rows="3" class="form-control mb-2" placeholder="Write a comment..." required></textarea>
                <input type="file" name="file" class="form-control mb-2">
                <button class="btn btn-primary">Add Comment</button>
            </form>

            @forelse($task->comments as $c)
                <div class="border rounded p-3 mb-2">
                    <div class="small text-muted mb-1">
                        {{ $c->user->name ?? 'User' }} · {{ $c->created_at->diffForHumans() }}
                    </div>
                    <div>{{ $c->content ?? $c->message ?? '' }}</div>
                    @if(!empty($c->attachment_path))
                        <div class="mt-2">
                            <a href="{{ Storage::disk('public')->url($c->attachment_path) }}" target="_blank">Attachment</a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-muted">No comments yet.</div>
            @endforelse
        </div>
    </div>

    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection
