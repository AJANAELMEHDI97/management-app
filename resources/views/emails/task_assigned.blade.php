<!doctype html>
<html>
<body>
  <h3>Task assignment</h3>
  <p>A task was assigned to you: <strong>{{ $task->title }}</strong></p>
  @if($task->project)
    <p>Project: {{ $task->project->name ?? $task->project->title }}</p>
  @endif
  <p>Open task: <a href="{{ route('tasks.show', $task) }}">{{ route('tasks.show', $task) }}</a></p>
</body>
</html>
