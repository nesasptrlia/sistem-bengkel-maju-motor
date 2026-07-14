<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background: #1f2937;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: .375rem;
            margin-bottom: .15rem;
        }
        .sidebar .nav-link:hover { background: #374151; color: #fff; }
        .sidebar .nav-link.active { background: #2563eb; color: #fff; }
        .sidebar .nav-link i { width: 1.25rem; }
        .brand { color: #fff; font-weight: 700; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .content-wrap { padding: 1.5rem; }
        @media print {
            .sidebar, .navbar, .no-print { display: none !important; }
            .content-wrap { padding: 0; }
            body { background: #fff; }
        }
    </style>
    @stack('head')
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar p-3 no-print">
            <a href="{{ route('dashboard') }}" class="brand d-block fs-5 mb-3 text-decoration-none">
                <i class="bi bi-wrench-adjustable-circle"></i> Maju Motor
            </a>
            <hr class="text-secondary">
            @php $r = auth()->user()->role; @endphp
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                @if(in_array($r, ['admin','kasir']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                        <i class="bi bi-people"></i> Pelanggan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kendaraan.*') ? 'active' : '' }}" href="{{ route('kendaraan.index') }}">
                        <i class="bi bi-truck"></i> Kendaraan
                    </a>
                </li>
                @endif

                @if($r === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mekanik.*') ? 'active' : '' }}" href="{{ route('mekanik.index') }}">
                        <i class="bi bi-person-gear"></i> Mekanik
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}" href="{{ route('user.index') }}">
                        <i class="bi bi-person-badge"></i> Pengguna
                    </a>
                </li>
                @endif

                @if(in_array($r, ['admin','mekanik']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sparepart.*') ? 'active' : '' }}" href="{{ route('sparepart.index') }}">
                        <i class="bi bi-box-seam"></i> Sparepart
                    </a>
                </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('servis.*') ? 'active' : '' }}" href="{{ route('servis.index') }}">
                        <i class="bi bi-tools"></i> Servis
                    </a>
                </li>

                @if(in_array($r, ['admin','kasir']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}" href="{{ route('pembayaran.index') }}">
                        <i class="bi bi-cash-coin"></i> Pembayaran
                    </a>
                </li>
                @endif

                @if($r === 'admin')
                <li class="nav-item mt-2"><span class="text-secondary small text-uppercase px-2">Laporan</span></li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('laporan.servis') ? 'active' : '' }}" href="{{ route('laporan.servis') }}">
                        <i class="bi bi-clipboard-data"></i> Laporan Servis
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('laporan.transaksi') ? 'active' : '' }}" href="{{ route('laporan.transaksi') }}">
                        <i class="bi bi-receipt"></i> Laporan Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('laporan.pendapatan') ? 'active' : '' }}" href="{{ route('laporan.pendapatan') }}">
                        <i class="bi bi-graph-up"></i> Laporan Pendapatan
                    </a>
                </li>
                @endif
            </ul>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-0">
            <nav class="navbar navbar-expand navbar-light bg-white border-bottom no-print">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1 fs-6">@yield('title', 'Dashboard')</span>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                                <span class="badge bg-primary text-capitalize">{{ auth()->user()->role }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="content-wrap">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show no-print">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show no-print">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show no-print">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
