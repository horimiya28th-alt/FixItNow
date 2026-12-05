@extends('layouts.app')
@section('title', ($service->exists ? 'Edit service' : 'Add a service').' - FixItNow')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card shadow-sm"><div class="card-body p-4">
  <h1 class="h3 mb-3">{{ $service->exists ? 'Edit service' : 'Add a service' }}</h1>
  <form method="POST" novalidate
        action="{{ $service->exists ? route('provider.services.update', $service) : route('provider.services.store') }}">
    @csrf
    @if($service->exists) @method('PUT') @endif

    <div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input id="title" name="title" maxlength="150" class="form-control @error('title') is-invalid @enderror"
             value="{{ old('title', $service->title) }}" required>
      @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
      <label for="category_id" class="form-label">Category</label>
      <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
        <option value="">Choose a category</option>
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected((string) old('category_id', $service->category_id) === (string) $c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
      @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea id="description" name="description" rows="4" maxlength="1000"
                class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $service->description) }}</textarea>
      @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
      <label for="base_price" class="form-label">Base price (PHP)</label>
      <input id="base_price" name="base_price" type="number" step="0.01" min="1" max="100000"
             class="form-control @error('base_price') is-invalid @enderror"
             value="{{ old('base_price', $service->base_price) }}" required>
      @error('base_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-check mb-3">
      <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
             {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
      <label class="form-check-label" for="is_active">Active (visible to customers)</label>
    </div>
    <button class="btn btn-primary">Save service</button>
    <a href="{{ route('provider.services.index') }}" class="btn btn-link">Cancel</a>
  </form>
</div></div>
</div></div>
@endsection
