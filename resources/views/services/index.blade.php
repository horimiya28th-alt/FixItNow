@extends('layouts.app')
@section('title', 'Browse services - FixItNow')
@section('content')
<h1 class="h3 mb-3">Browse services</h1>

<form method="GET" action="{{ route('services.index') }}" class="row g-2 mb-4">
  <div class="col-md-5">
    <label for="q" class="visually-hidden">Search</label>
    <input type="search" id="q" name="q" value="{{ $q }}" class="form-control" placeholder="Search services (e.g. faucet, aircon)">
  </div>
  <div class="col-md-3">
    <label for="category" class="visually-hidden">Category</label>
    <select id="category" name="category" class="form-select">
      <option value="">All categories</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}" @selected((string) $category === (string) $c->id)>{{ $c->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2">
    <label for="sort" class="visually-hidden">Sort</label>
    <select id="sort" name="sort" class="form-select">
      <option value="newest" @selected($sort === 'newest')>Newest</option>
      <option value="price_asc" @selected($sort === 'price_asc')>Lowest price</option>
      <option value="price_desc" @selected($sort === 'price_desc')>Highest price</option>
    </select>
  </div>
  <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
</form>

<div class="row g-3">
  @forelse($services as $s)
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow-sm"><div class="card-body d-flex flex-column">
        <span class="badge text-bg-light align-self-start mb-2">{{ $s->category->name }}</span>
        <h2 class="h5">{{ $s->title }}</h2>
        <p class="text-muted small mb-2">by {{ $s->provider->business_name }}</p>
        <p class="flex-grow-1">{{ \Illuminate\Support\Str::limit($s->description, 90) }}</p>
        <div class="d-flex justify-content-between align-items-center">
          <strong>&#8369;{{ number_format($s->base_price, 2) }}</strong>
          <a href="{{ route('services.show', $s) }}" class="btn btn-outline-primary btn-sm">View details</a>
        </div>
      </div></div>
    </div>
  @empty
    <div class="col-12"><div class="alert alert-secondary">No services found. Try a different search.</div></div>
  @endforelse
</div>
<div class="mt-3">{{ $services->links('pagination::bootstrap-5') }}</div>
@endsection
