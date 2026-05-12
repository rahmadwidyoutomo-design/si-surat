<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SI-Surat') - Sistem Informasi Surat Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; }
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; }
        .sidebar {
            position: fixed; top: 0; left: 0; width: var(--sidebar-width);
            height: 100vh; background: #2c3e50; color: #ecf0f1;
            overflow-y: auto; z-index: 1000; transition: .3s;
        }
        .sidebar .brand { padding: 20px; text-align: center; border-bottom: 1px solid #34495e; }
        .sidebar .brand h4 { margin: 0; color: #fff; font-weight: 700; }
        .sidebar .brand small { color: #95a5a6; }
        .sidebar .nav-link {
            color: #bdc3c7; padding: 12px 20px; display: flex;
            align-items: center; gap: 10px; transition: .2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: #34495e; color: #fff;
        }
        .sidebar .nav-link i { font-size: 1.1rem; width: 24px; text-align: center; }
        .main-content { margin-left: var(--sidebar-width); padding: 20px; min-height: 100vh; }
        .topbar {
            background: #fff; padding: 15px 25px; border-radius: 8px;
            margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,.05);
            display: flex; justify-content: space-between; align-items: center;
        }
        .card { border: none; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .stat-card { border-left: 4px solid; }
        .stat-card.primary { border-color: #3498db; }
        .stat-card.success { border-color: #27ae60; }
        .stat-card.warning { border-color: #f39c12; }
        .stat-card.info { border-color: #8e44ad; }
        /* Sidebar section label */
        .sidebar .nav-section-label {
            color: #ecf0f1; font-size: 0.7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1px;
            padding: 8px 20px 4px; display: block; opacity: 0.8;
        }

        /* Fix pagination SVG icons */
        .pagination svg {
            width: 20px; height: 20px;
        }
        .pagination { margin: 0; }
        .page-link { font-size: 0.875rem; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <h4><i class="bi bi-envelope-paper"></i> SI-Surat</h4>
            <small>Manajemen Surat Desa</small>
        </div>
        <nav class="mt-3">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('surat.index') }}" class="nav-link {{ request()->routeIs('surat.*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> Surat Keluar
            </a>
            <a href="{{ route('surat-masuk.index') }}" class="nav-link {{ request()->routeIs('surat-masuk.*') ? 'active' : '' }}">
                <i class="bi bi-envelope-open"></i> Surat Masuk
                @php
                    $unread = \App\Models\SuratMasuk::where('ditujukan_kepada', auth()->id())->where('status', 'belum_dibaca')->count();
                @endphp
                @if($unread > 0)
                    <span class="badge bg-danger ms-auto">{{ $unread }}</span>
                @endif
            </a>

            @if(auth()->user()->isAdmin())
                <hr class="border-secondary mx-3 my-2">
                <span class="nav-section-label">ADMIN MENU</span>
                <a href="{{ route('settings.edit') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> Pengaturan Surat
                </a>
                <a href="{{ route('templates.index') }}" class="nav-link {{ request()->routeIs('templates.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i> Template Surat
                </a>
                <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-folder"></i> Kategori Surat
                </a>
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Kelola Pengguna
                </a>
            @endif
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <div>
                <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <span class="fw-semibold">@yield('title', 'Dashboard')</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">
                    <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                    <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</span>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
