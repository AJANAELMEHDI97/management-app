@extends('layouts.app')

@section('content')
  <div class="container" style="max-width:720px">
    <div class="card">
      <h3 style="margin-top:0">You’re logged out</h3>
      <p class="text-muted">
        This app currently uses a minimal placeholder for the login screen.
        If you install Breeze/Jetstream later, this page can go away.
      </p>

      <a href="{{ route('projects.index') }}" class="btn btn-primary">
        Go to Projects
      </a>
    </div>
  </div>
@endsection
