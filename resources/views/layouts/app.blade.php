<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon Profil - SPEED HOME</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased" style="background: var(--bg-light)">
    <div class="min-h-screen">
        {{-- Custom Simple Nav for Profile --}}
        <nav style="background: white; border-bottom: 1px solid #eee; padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center;">
            <a href="/" class="logo">
                <i class="fas fa-bolt-lightning" style="color: var(--secondary)"></i>
                SPEED<span>HOME</span>
            </a>
            <div style="display:flex; gap: 1.5rem; align-items:center;">
                <a href="{{ route('dashboard') }}" style="text-decoration:none; color: var(--text-main); font-weight:600;">Tableau de bord</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:var(--danger-main); font-weight:700; cursor:pointer;">QUITTER</button>
                </form>
            </div>
        </nav>

        <!-- Page Heading -->
        @isset($header)
            <header style="background: white; padding: 2.5rem 5%; border-bottom: 1px solid #f1f1f1;">
                <div class="max-w-7xl mx-auto">
                    <h2 style="font-size: 2rem; color: var(--primary-dark); font-weight: 800;">{{ $header }}</h2>
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main style="padding: 4rem 5%;">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
