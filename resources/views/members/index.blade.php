@extends('layouts.app')

@section('content')
<div class="container py-4">

    @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h1 class="mb-4">Members</h1>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">All Users</h5>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Specialty</th>
                            <th>Role</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                            @php $itsYou = auth()->id() === $u->id; @endphp
                            <tr>
                                <td>
                                    {{ $u->name }}
                                    @if($itsYou)
                                        <span class="badge bg-info ms-2">It's you!</span>
                                    @endif
                                </td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->specialty ?? '—' }}</td>
                                <td>
                                    @if($u->is_admin)
                                        <span class="badge bg-danger">Admin</span>
                                    @else
                                        <span class="badge bg-secondary">Member</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if(auth()->user()?->isAdmin())
                                        <div class="d-inline-block">
                                            <form action="{{ route('members.update', $u) }}" method="POST" class="d-flex gap-2">
                                                @csrf
                                                @method('PATCH')

                                                <select name="role" class="form-select form-select-sm" style="width:auto">
                                                    <option value="member" @selected($u->role==='member')>Member</option>
                                                    <option value="admin"  @selected($u->role==='admin')>Admin</option>
                                                </select>

                                                <input type="text" name="specialty" value="{{ $u->specialty }}" placeholder="Specialty"
                                                       class="form-control form-control-sm" style="max-width: 200px" />

                                                <button class="btn btn-sm btn-primary">Save</button>
                                            </form>
                                        </div>

                                        @if(!$itsYou)
                                            <form action="{{ route('members.destroy', $u) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Delete this member?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger ms-2">Delete</button>
                                            </form>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted">No users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    @if(auth()->user()?->isAdmin())
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Create New Member</h5>

                <form action="{{ route('members.store') }}" method="POST" class="row g-3">
                    @csrf

                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <option value="member" selected>Member</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Specialty</label>
                        <input list="specialty-list" name="specialty" class="form-control" value="{{ old('specialty') }}">
                        <datalist id="specialty-list">
                            @foreach($specialties as $s)
                                <option value="{{ $s }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-primary">Create Member</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
@endsection
