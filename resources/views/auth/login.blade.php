@extends('layouts.app')

@section('content')
<div class="py-5" style="min-height: calc(100vh - 120px);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-8 col-lg-6">
                <div class="card shadow border-0">
                    <div class="card-body p-4 p-lg-5">
                        <div class="text-center mb-4">
                            <div class="fw-bold fs-4">Welcome back <span class="ms-1">👋</span></div>
                            <div class="text-muted">Sign in to continue managing your projects.</div>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.post') }}" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="{{ old('email','admin@example.com') }}" class="form-control" required autofocus>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" value="password" class="form-control" required>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>
                                <a href="{{ route('projects.index') }}" class="small text-decoration-none">Back to Projects</a>
                            </div>

                            <button class="btn btn-primary w-100">Login</button>

                            <div class="text-muted small mt-3">
                                Tip: if you don’t have a user yet, create one in DB or tinker (e.g. <code>admin@example.com / password</code>).
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
