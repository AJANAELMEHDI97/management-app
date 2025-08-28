@extends('layouts.app')

@section('content')
<div class="text-center py-5">
  <h1 class="display-4 fw-bold">404</h1>
  <p class="lead">The page you are looking for could not be found.</p>
  <a href="{{ route('home') }}" class="btn btn-primary">Back to dashboard</a>
</div>
@endsection
