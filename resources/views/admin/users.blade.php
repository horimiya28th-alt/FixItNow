@extends('layouts.app')
@section('title', 'Users and roles - FixItNow')
@section('content')
<h1 class="h3 mb-3">Users and roles</h1>

<form method="GET" action="{{ route('admin.users') }}" class="row g-2 mb-3">
  <div class="col-md-6">
    <label for="q" class="visually-hidden">Search</label>
    <input type="search" id="q" name="q" value="{{ $q }}" class="form-control" placeholder="Search name or email">
  </div>
  <div class="col-md-3">
    <label for="role" class="visually-hidden">Role</label>
    <select id="role" name="role" class="form-select">
      <option value="">All roles</option>
      @foreach(\App\Models\User::ROLES as $r)
        <option value="{{ $r }}" @selected($role === $r)>{{ ucfirst($r) }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3"><button class="btn btn-primary w-100">Search</button></div>
</form>

<div class="table-responsive">
<table class="table table-sm table-bordered align-middle bg-white">
  <thead class="table-primary">
    <tr><th>Name</th><th>Email</th><th>Role</th><th>Provider status</th><th>Active</th></tr>
  </thead>
  <tbody>
  @forelse($users as $u)
    <tr>
      <td>{{ $u->full_name }}</td>
      <td>{{ $u->email }}</td>
      <td>
        @if($u->is(auth()->user()))
          {{ $u->roleLabel() }} <span class="text-muted small">(you)</span>
        @else
          <form method="POST" action="{{ route('admin.users.role', $u) }}" class="d-flex gap-1">
            @csrf @method('PATCH')
            <label class="visually-hidden" for="role-{{ $u->id }}">Role for {{ $u->full_name }}</label>
            <select name="role" id="role-{{ $u->id }}" class="form-select form-select-sm">
              @foreach(\App\Models\User::ROLES as $r)
                <option value="{{ $r }}" @selected($u->role === $r)>{{ ucfirst($r) }}</option>
              @endforeach
            </select>
            <button class="btn btn-sm btn-outline-primary">Save</button>
          </form>
        @endif
      </td>
      <td>
        @if($u->providerProfile)
          <form method="POST" action="{{ route('admin.providers.verify', $u->providerProfile) }}" class="d-flex gap-1">
            @csrf @method('PATCH')
            <label class="visually-hidden" for="ver-{{ $u->id }}">Verification for {{ $u->full_name }}</label>
            <select name="status" id="ver-{{ $u->id }}" class="form-select form-select-sm">
              @foreach(\App\Models\ProviderProfile::STATUSES as $s)
                <option value="{{ $s }}" @selected($u->providerProfile->verification_status === $s)>{{ ucfirst($s) }}</option>
              @endforeach
            </select>
            <button class="btn btn-sm btn-outline-primary">Save</button>
          </form>
        @else
          <span class="text-muted">&ndash;</span>
        @endif
      </td>
      <td>
        @if($u->is(auth()->user()))
          Yes
        @else
          <form method="POST" action="{{ route('admin.users.active', $u) }}">
            @csrf @method('PATCH')
            <button class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
              {{ $u->is_active ? 'Disable' : 'Enable' }}
            </button>
          </form>
        @endif
      </td>
    </tr>
  @empty
    <tr><td colspan="5" class="text-center text-muted">No users found.</td></tr>
  @endforelse
  </tbody>
</table>
</div>
{{ $users->links('pagination::bootstrap-5') }}
@endsection
