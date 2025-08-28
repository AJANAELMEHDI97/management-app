@extends('layouts.app')

@section('content')
<div class="container">
    <div class="page-title">Edit Task</div>

    <form action="{{ route('tasks.update', ['project' => $task->project_id, 'task' => $task->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $task->title }}" required>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" class="form-control">
                <option value="todo" {{ $task->status === 'todo' ? 'selected' : '' }}>Todo</option>
                <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="done" {{ $task->status === 'done' ? 'selected' : '' }}>Done</option>
            </select>
        </div>

        <div class="form-group">
            <label for="priority">Priority</label>
            <select name="priority" class="form-control">
                <option value="low" {{ $task->priority === 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ $task->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ $task->priority === 'high' ? 'selected' : '' }}>High</option>
            </select>
        </div>

        <div class="form-group">
            <label for="assignee_id">Assignee</label>
            <select name="assignee_id" class="form-control">
                <option value="">— Unassigned —</option>
                @foreach(\App\Models\User::all() as $user)
                    <option value="{{ $user->id }}" {{ $task->assignee_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} — {{ $user->email }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="due_date">Due Date</label>
            <input type="date" name="due_date" class="form-control"
                   value="{{ $task->due_date ? \Illuminate\Support\Carbon::parse($task->due_date)->format('Y-m-d') : '' }}">
        </div>

        <div class="form-group">
            <label for="actual_cost">Actual Cost</label>
            <input type="number" step="0.01" name="actual_cost" class="form-control" value="{{ $task->actual_cost }}">
        </div>

        <button type="submit" class="btn btn-primary">Update Task</button>
        <a href="{{ route('projects.show', $task->project_id) }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
