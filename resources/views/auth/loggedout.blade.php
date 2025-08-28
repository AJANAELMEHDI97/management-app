@extends('layouts.app')

@section('content')
  <div class="row" style="display:flex;justify-content:center">
    <div class="col-md-7">
      <div class="card">
        <h3 style="margin-top:0">You're logged out</h3>
        <p class="text-muted">You can sign in again when you’re ready.</p>
        <a href="{{ route('login') }}" class="btn btn-primary">Go to Login</a>
        <a href="{{ route('projects.index') }}" class="btn btn-default">Back to Projects</a>
      </div>
    </div>
  </div>
@endsection
