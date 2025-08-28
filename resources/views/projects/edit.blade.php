@extends('layouts.app')

@section('title','Edit Project')
@section('content')
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="card shadow-sm">
        <div class="card-body">
          <h1 class="h4 mb-4">Edit Project</h1>

          @if($errors->any())
            <div class="alert alert-danger py-2">
              <ul class="mb-0 small">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('projects.update', $project) }}" method="POST" class="vstack gap-3">
            @csrf @method('PUT')

            <div>
              <label class="form-label">Name</label>
              <input name="name" class="form-control" value="{{ old('name', $project->name) }}" required>
            </div>

            <div>
              <label class="form-label">Client</label>
              <input name="client" class="form-control" value="{{ old('client', $project->client) }}">
            </div>

            <div>
              <label class="form-label">Description</label>
              <textarea name="description" rows="5" class="form-control">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Budget</label>
                <input name="budget" type="number" step="0.01" min="0" class="form-control" value="{{ old('budget', $project->budget) }}">
              </div>
              <div class="col-md-8">
                <label class="form-label">Status</label>
                <input name="status" class="form-control" value="{{ old('status', $project->status) }}">
              </div>
            </div>

            <div class="d-flex gap-2 mt-2">
              <button class="btn btn-primary">Save</button>
              <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection
