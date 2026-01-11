<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Bengkel Motor')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #2c3e50;
            color: white;
            min-height: 100vh;
        }
        .sidebar .nav-link {
            color: #ecf0f1;
        }
        .sidebar .nav-link:hover {
            color: white;
            background-color: #34495e;
            border-radius: 0.5rem;
        }
        .sidebar .nav-link.active {
            background-color: #3498db;
            color: white;
        }
        .navbar-top {
            background-color: #34495e;
            color: white;
        }
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .stat-card {
            border-left: 4px solid #3498db;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar p-3" style="width: 250px;">
            <div class="mb-4">
                <h5 class="text-white"><i class="bi bi-tools"></i> Bengkel Motor</h5>
                <small class="text-secondary">Sistem Manajemen</small>
            </div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ Route::currentRouteName() === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ str_starts_with(Route::currentRouteName(), 'vehicles') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">
                        <i class="bi bi-car-front"></i> Kendaraan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ str_starts_with(Route::currentRouteName(), 'service-orders') ? 'active' : '' }}" href="{{ route('service-orders.index') }}">
                        <i class="bi bi-wrench"></i> Service Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ str_starts_with(Route::currentRouteName(), 'inventory') ? 'active' : '' }}" href="{{ route('inventory.index') }}">
                        <i class="bi bi-box-seam"></i> Inventory
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ str_starts_with(Route::currentRouteName(), 'invoices') ? 'active' : '' }}" href="{{ route('invoices.index') }}">
                        <i class="bi bi-receipt"></i> Invoice
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div style="flex: 1;">
            <!-- Navbar Top -->
            <nav class="navbar navbar-top px-4">
                <span class="navbar-brand mb-0 h1">Sistem Bengkel Motor</span>
                <span class="text-white">Selamat datang di sistem manajemen bengkel</span>
            </nav>

            <!-- Page Content -->
            <div class="p-4">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Ada kesalahan!</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
