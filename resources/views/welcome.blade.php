<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'CineFile') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Premium CSS -->
    <link href="{{ asset('css/premium.css') }}" rel="stylesheet">

    <style>
        .hero-section {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -0.05em;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--text-muted);
            max-width: 600px;
            margin-bottom: 2.5rem;
        }

        .nav-top {
            position: absolute;
            top: 0;
            right: 0;
            padding: 2rem;
            z-index: 10;
        }
    </style>
</head>

<body>
    <div class="nav-top">
        @if (Route::has('login'))
            <div class="d-flex gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-outline-light rounded-pill px-4">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light rounded-pill px-4">Log in</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-premium rounded-pill px-4">Register</a>
                    @endif
                @endauth
            </div>
        @endif
    </div>

    <div class="hero-section animate-fade-in">
        <h1 class="hero-title text-gradient">CineFile</h1>
        <p class="hero-subtitle">
            Your personal, premium movie and series watchlist. Track what you've watched, rate your favorites, and never
            forget a title again.
        </p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-premium btn-lg rounded-pill px-5 py-3 fs-5">Start Tracking
                Now</a>
        @else
            <a href="{{ url('/dashboard') }}" class="btn btn-premium btn-lg rounded-pill px-5 py-3 fs-5">Go to Dashboard</a>
        @endguest
    </div>
</body>

</html>