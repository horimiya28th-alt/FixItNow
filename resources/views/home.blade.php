@extends('layouts.app')
@section('title', 'FixItNow - Home services in Cebu City')
@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
    <h1 class="display-6 fw-bold">Find trusted home-service providers in Cebu City</h1>
    <p class="lead">Book plumbers, electricians, aircon technicians and cleaners. Providers manage their own services and jobs.</p>
    <a class="btn btn-primary btn-lg me-2" href="{{ route('services.index') }}">Browse services</a>
    @guest
        <a class="btn btn-outline-primary btn-lg" href="{{ route('register') }}">Create an account</a>
    @else
        <a class="btn btn-outline-primary btn-lg" href="{{ route('dashboard') }}">My dashboard</a>
    @endguest
</div>
<div class="alert alert-info">Online payment through PayMongo is added in the next project increment.</div>
@endsection
