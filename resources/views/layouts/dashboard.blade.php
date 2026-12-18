<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — PawCare')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pawcare.css') }}">
</head>
<body>
    @php $role = session('pawcare_role'); @endphp
    <div class="app-shell">
        <aside class="sidebar">
            <div>
                <a href="{{ route('home') }}" class="brand" style="padding: 4px 10px 18px;">
                    <img src="{{ asset('images/iconpawcare.png') }}" alt="PawCare">
                    <span>PawCare</span>
                </a>

                <div class="sidebar-group-title">Utama</div>
                @if($role === 'SuperAdmin')
                    <a href="{{ route('dashboard.superadmin') }}" class="sidebar-link {{ request()->routeIs('dashboard.superadmin') ? 'active' : '' }}">Overview System</a>
                @elseif($role === 'Koordinator')
                    <a href="{{ route('dashboard.koordinator') }}" class="sidebar-link {{ request()->routeIs('dashboard.koordinator') ? 'active' : '' }}">Dashboard Koordinator</a>
                @elseif($role === 'Perawat Hewan')
                    <a href="{{ route('dashboard.perawat') }}" class="sidebar-link {{ request()->routeIs('dashboard.perawat') ? 'active' : '' }}">Dashboard Perawat</a>
                @endif

                <div class="sidebar-group-title">Data Master</div>
                <a href="{{ route('admin.hewan.index') }}" class="sidebar-link {{ request()->routeIs('admin.hewan.*') ? 'active' : '' }}">Hewan</a>
                <a href="{{ route('admin.jenis.index') }}" class="sidebar-link {{ request()->routeIs('admin.jenis.*') ? 'active' : '' }}">Jenis Hewan</a>
                <a href="{{ route('admin.ras.index') }}" class="sidebar-link {{ request()->routeIs('admin.ras.*') ? 'active' : '' }}">Ras Hewan</a>
                <a href="{{ route('admin.kandang.index') }}" class="sidebar-link {{ request()->routeIs('admin.kandang.*') ? 'active' : '' }}">Kandang</a>
                <a href="{{ route('admin.vaksin.index') }}" class="sidebar-link {{ request()->routeIs('admin.vaksin.*') ? 'active' : '' }}">Vaksin</a>

                @if(in_array($role, ['SuperAdmin', 'Koordinator']))
                    <a href="{{ route('admin.pengadopsi.index') }}" class="sidebar-link {{ request()->routeIs('admin.pengadopsi.*') ? 'active' : '' }}">Pengadopsi</a>
                @endif
                @if($role === 'SuperAdmin')
                    <a href="{{ route('admin.pengguna.index') }}" class="sidebar-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">Pengguna</a>
                    <a href="{{ route('admin.donasi.index') }}" class="sidebar-link {{ request()->routeIs('admin.donasi.*') ? 'active' : '' }}">Donasi</a>
                @endif

                <div class="sidebar-group-title">Transaksi</div>
                <a href="{{ route('admin.riwayat-kesehatan.index') }}" class="sidebar-link {{ request()->routeIs('admin.riwayat-kesehatan.*') ? 'active' : '' }}">Riwayat Kesehatan</a>
                <a href="{{ route('admin.penempatan-kandang.index') }}" class="sidebar-link {{ request()->routeIs('admin.penempatan-kandang.*') ? 'active' : '' }}">Penempatan Kandang</a>
                @if(in_array($role, ['SuperAdmin', 'Koordinator']))
                    <a href="{{ route('admin.jadwal-kunjungan.index') }}" class="sidebar-link {{ request()->routeIs('admin.jadwal-kunjungan.*') ? 'active' : '' }}">Jadwal Kunjungan</a>
                    <a href="{{ route('admin.transaksi-adopsi.index') }}" class="sidebar-link {{ request()->routeIs('admin.transaksi-adopsi.*') ? 'active' : '' }}">Transaksi Adopsi</a>
                    <a href="{{ route('pembayaran.index') }}" class="sidebar-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">Pembayaran</a>

                    <div class="sidebar-group-title">Laporan</div>
                    <a href="{{ route('admin.laporan.donasi.pdf') }}" target="_blank" class="sidebar-link">Laporan Donasi (PDF)</a>
                    <a href="{{ route('admin.laporan.pemasukan.pdf') }}" target="_blank" class="sidebar-link">Laporan Pemasukan (PDF)</a>
                    <a href="{{ route('admin.laporan.donasi.excel') }}" class="sidebar-link">Export Donasi (CSV)</a>
                @endif
            </div>

            <div style="border-top: 1px solid var(--border); padding-top: 14px; margin-top: 20px;">
                <a href="{{ route('home') }}" class="sidebar-link">Halaman Utama</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link" style="width:100%; border:none; background:none; cursor:pointer; text-align:left;">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div>
                    <strong>@yield('page_title', 'Dashboard')</strong>
                </div>
                <div style="display:flex; align-items:center; gap:12px;">
                    <span class="badge badge-neutral">{{ $role }}</span>
                    <span style="font-size:14px; font-weight:600;">{{ session('pawcare_name') }}</span>
                </div>
            </header>

            <main class="main-content">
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

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
