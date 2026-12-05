@extends('layouts.app')
@section('title', 'Access denied - FixItNow')
@section('content')
<div class="text-center py-5">
  <h1 class="display-5">Access denied</h1>
  <p class="lead">Your account does not have permission to open this page.</p>
  @auth
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to my dashboard</a>
  @else
    <a href="{{ route('login') }}" class="btn btn-primary">Log in</a>
  @endauth
</div>
@endsection
