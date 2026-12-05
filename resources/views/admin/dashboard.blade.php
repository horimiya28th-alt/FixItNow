@extends('layouts.app')
@section('title', 'Administrator dashboard - FixItNow')
@section('content')
<h1 class="h3 mb-3">Administrator dashboard</h1>
<div class="row g-3 mb-4">
  @foreach($counts as $label => $n)
    <div class="col-6 col-md-3"><div class="card text-center"><div class="card-body">
      <div class="display-6">{{ $n }}</div><div class="text-muted">{{ $label }}</div>
    </div></div></div>
  @endforeach
</div>

<div class="card"><div class="card-body">
  <h2 class="h5">Providers waiting for verification</h2>
  @forelse($pending as $p)
    <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom py-2">
      <div><strong>{{ $p->business_name }}</strong> <span class="text-muted">({{ $p->user->email }})</span></div>
      <form method="POST" action="{{ route('admin.providers.verify', $p) }}" class="d-flex gap-2">
        @csrf @method('PATCH')
        <button name="status" value="verified" class="btn btn-success btn-sm">Verify</button>
        <button name="status" value="rejected" class="btn btn-outline-danger btn-sm">Reject</button>
      </form>
    </div>
  @empty
    <p class="text-muted mb-0">No providers are waiting.</p>
  @endforelse
</div></div>
<a href="{{ route('admin.users') }}" class="btn btn-primary mt-3">Manage users and roles</a>
@endsection
