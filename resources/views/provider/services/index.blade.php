@extends('layouts.app')
@section('title', 'My services - FixItNow')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">My services</h1>
  <a href="{{ route('provider.services.create') }}" class="btn btn-primary btn-sm">Add a service</a>
</div>
@if($profile->verification_status !== 'verified')
  <div class="alert alert-warning">Your profile is not verified yet. Your services are hidden from customers until an administrator verifies you.</div>
@endif
<div class="table-responsive">
<table class="table table-sm table-bordered align-middle bg-white">
  <thead class="table-primary"><tr><th>Title</th><th>Category</th><th>Price</th><th>Active</th><th></th></tr></thead>
  <tbody>
  @forelse($services as $s)
    <tr>
      <td>{{ $s->title }}</td>
      <td>{{ $s->category->name }}</td>
      <td>&#8369;{{ number_format($s->base_price, 2) }}</td>
      <td>{{ $s->is_active ? 'Yes' : 'No' }}</td>
      <td class="d-flex gap-1">
        <a href="{{ route('provider.services.edit', $s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
        <form method="POST" action="{{ route('provider.services.toggle', $s) }}">
          @csrf
          <button class="btn btn-sm {{ $s->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">{{ $s->is_active ? 'Deactivate' : 'Activate' }}</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="5" class="text-center text-muted">You have no services yet.</td></tr>
  @endforelse
  </tbody>
</table>
</div>
@endsection
