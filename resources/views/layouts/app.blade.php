<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FixItNow')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .skip-link { position: absolute; left: -999px; top: 0; z-index: 2000; background: #fff; padding: .5rem 1rem; }
        .skip-link:focus { left: 0; }
        :focus-visible { outline: 3px solid #ffc107; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }
    </style>
</head>
<body class="bg-light">
<a class="skip-link" href="#main">Skip to content</a>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">FixItNow</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
                aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('services.index') }}">Browse services</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    @if(auth()->user()->hasRole('customer'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('bookings.index') }}">My bookings</a></li>
                    @endif
                    @if(auth()->user()->hasRole('provider'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('provider.requests') }}">Job requests</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('provider.services.index') }}">My services</a></li>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.users') }}">Users and roles</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">My profile</a></li>
                @endauth
            </ul>
            <ul class="navbar-nav ms-auto align-items-lg-center">
                @auth
                    <li class="nav-item"><span class="navbar-text me-3">{{ auth()->user()->full_name }}
                        <span class="badge text-bg-light">{{ auth()->user()->roleLabel() }}</span></span></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Log out</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Log in</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-sm" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main id="main" class="container py-4">
    @if(session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    @if($errors->has('users'))
        <div class="alert alert-danger" role="alert">{{ $errors->first('users') }}</div>
    @endif
    @if($errors->has('booking'))
        <div class="alert alert-danger" role="alert">{{ $errors->first('booking') }}</div>
    @endif
    @yield('content')
</main>

<footer class="container py-3 text-muted small">FixItNow &ndash; Local Home-Services Booking and Payment Platform, Cebu City</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
