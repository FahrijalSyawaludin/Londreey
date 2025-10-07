<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Londree Notes') }} - @yield('pageTitle', 'Dashboard')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
    
</head>
<body>
    <div class="d-flex min-vh-100" id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper" class="d-flex flex-column bg-white border-end shadow-sm h-100" style="width: 250px;">
            <div class="sidebar-heading text-center py-4">
                <a href="{{ route('dashboard') }}">
                    <img src="{{ asset('img/londreey-logo.png') }}" alt="Logo" width="100">
                </a>                            
            </div>
            <div class="list-group list-group-flush flex-grow-1 sidebar-menu">
                <a href="{{ route('customers.index') }}" class="list-group-item {{ request()->routeIs('customers.index') ? 'active' : '' }}">
                    <i class="bi bi-people-fill me-2"></i> Data Pelanggan
                </a>             
                <a href="{{ route('customers.proses') }}" class="list-group-item {{ request()->routeIs('customers.proses') || request()->routeIs('customers.selesai') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill me-2"></i> Kelola Laundry
                </a>                      
                <a href="{{ route('keuangan.index') }}" class="list-group-item {{ request()->routeIs('keuangan.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2 me-2"></i> Kelola Keuangan
                </a>                
                <a href="{{ route('customers.prioritas') }}" class="list-group-item {{ request()->routeIs('customers.prioritas') ? 'active' : '' }}">
                    <i class="bi bi-star-fill me-2"></i> Kelola Prioritas
                </a>
                <a href="{{ route('pegawai.index') }}" class="list-group-item {{ request()->routeIs('pegawai.index') ? 'active' : '' }}">
                    <i class="bi bi-person-fill me-2"></i> Kelola Pegawai
                </a>
            </div>
            
            <div class="border-top p-3 text-center small">
                <a href="{{ route('profile.edit') }}" class="text-decoration-none text-dark d-block mb-2">
                    <i class="bi bi-person-circle"></i>
                    <strong>{{ Auth::user()->name }}</strong>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">Logout</button>
                </form>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper" class="flex-grow-1 d-flex flex-column h-100">
            <nav class="navbar navbar-light bg-light border-bottom px-4 py-3">
                <span class="navbar-brand fw-bold">@yield('pageTitle', 'Dashboard')</span>
            </nav>

            <main class="container-fluid py-4 flex-grow-1">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>

</html>
