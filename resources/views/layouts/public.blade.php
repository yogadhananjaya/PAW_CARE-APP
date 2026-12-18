<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PawCare — Sistem Digital Adopsi & Manajemen Shelter')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pawcare.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/iconpawcare.png') }}" alt="PawCare">
                <span>PawCare</span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('katalog') }}" class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}">Katalog Hewan</a>
                <a href="{{ route('donasi') }}" class="nav-link {{ request()->routeIs('donasi') ? 'active' : '' }}">Donasi</a>
                <a href="{{ route('petunjuk') }}" class="nav-link {{ request()->routeIs('petunjuk') ? 'active' : '' }}">Petunjuk Adopsi</a>
            </nav>

            <div class="nav-actions">
                @if(session('pawcare_auth'))
                    @php
                        $dashRoute = match(session('pawcare_role')) {
                            'SuperAdmin' => route('dashboard.superadmin'),
                            'Koordinator' => route('dashboard.koordinator'),
                            'Perawat Hewan' => route('dashboard.perawat'),
                            default => route('dashboard.pengadopsi'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="btn btn-outline btn-sm">Dashboard ({{ session('pawcare_name') }})</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endif
            </div>
        </div>
    </header>

    <main>
        <div class="container" style="padding-top: 20px;">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="padding-left: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="footer">
        <div class="container" style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:12px;">
            <span>&copy; {{ date('Y') }} PawCare Shelter &mdash; Sistem Digital Adopsi &amp; Manajemen Shelter.</span>
            <span>Transparansi adopsi, rekam medis, dan donasi.</span>
        </div>
    </footer>

    @if(session('pawcare_auth') && session('pawcare_role') === 'Pengadopsi')
        @include('components.pawbot-widget')
    @endif

    @stack('scripts')
</body>
</html>
