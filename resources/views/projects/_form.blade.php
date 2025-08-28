@csrf
<div class="form-uni">
  <div class="field"><label>Title</label><input type="text" name="name" value="{{ old('name', $project->name ?? '') }}" class="form-control" required></div>
  <div class="field"><label>Client</label><input type="text" name="client" value="{{ old('client', $project->client ?? '') }}" class="form-control"></div>
  <div class="field"><label>Description</label><textarea name="description" class="form-control">{{ old('description', $project->description ?? '') }}</textarea></div>
  <div class="field"><label>Budget</label><input type="number" step="0.01" min="0" name="budget" value="{{ old('budget', $project->budget ?? 0) }}" class="form-control"></div>
  <div class="field"><label>Status</label>
    @php $s = old('status', $project->status ?? 'not started'); @endphp
    <select name="status" class="form-control">
      <option value="not started" {{ $s==='not started'?'selected':'' }}>Not started</option>
      <option value="in progress" {{ $s==='in progress'?'selected':'' }}>In progress</option>
      <option value="on hold" {{ $s==='on hold'?'selected':'' }}>On hold</option>
      <option value="completed" {{ $s==='completed'?'selected':'' }}>Completed</option>
    </select>
  </div>
</div>
