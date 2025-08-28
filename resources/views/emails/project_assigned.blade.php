<!doctype html>
<html>
<body>
  <h3>Project assignment</h3>
  <p>Hello {{ $member->name }},</p>
  <p>You were just added to the project: <strong>{{ $project->name ?? $project->title }}</strong>.</p>
  <p>Open project: <a href="{{ route('projects.show', $project) }}">{{ route('projects.show', $project) }}</a></p>
</body>
</html>
