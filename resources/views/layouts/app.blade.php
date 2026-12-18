<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'In-TI') - In-TI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; min-height: 100vh; }
        .stat-card { border: 0; border-left: 4px solid; }
        .app-wrapper { min-height: calc(100vh - 56px); position: relative; }
        .app-sidebar {
            width: 240px;
            flex-shrink: 0;
            transition: margin-left .2s ease, transform .2s ease;
        }
        .app-sidebar .nav-link {
            color: rgba(255, 255, 255, .75);
            border-radius: .5rem;
            padding: .6rem .9rem;
            display: flex;
            align-items: center;
            gap: .65rem;
        }
        .app-sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, .1);
        }
        .app-sidebar .nav-link.active {
            color: #fff;
            background: #0d6efd;
        }
        .app-main { min-width: 0; }
        .sidebar-backdrop { display: none; }

        @media (min-width: 992px) {
            .app-wrapper.sidebar-collapsed .app-sidebar {
                margin-left: -240px;
            }
        }
        @media (max-width: 991.98px) {
            .app-sidebar {
                position: fixed;
                top: 56px;
                left: 0;
                bottom: 0;
                z-index: 1040;
                transform: translateX(-100%);
            }
            .app-wrapper.sidebar-open .app-sidebar {
                transform: translateX(0);
            }
            .app-wrapper.sidebar-open .sidebar-backdrop {
                display: block;
                position: fixed;
                inset: 56px 0 0 0;
                background: rgba(0, 0, 0, .45);
                z-index: 1035;
            }
        }
    </style>
</head>
<body>
<header class="navbar navbar-dark bg-dark sticky-top shadow-sm px-3" style="height: 56px;">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-light btn-sm" type="button" id="sidebarToggle" aria-label="Toggle menu navigasi" title="Tampilkan / Sembunyikan Menu">
            <i class="bi bi-list fs-5 lh-1"></i>
        </button>
        <a class="navbar-brand fw-semibold mb-0 ms-1" href="{{ route('dashboard') }}">
            <i class="bi bi-hdd-network"></i> In-TI
        </a>
    </div>
    <div class="d-flex align-items-center text-white gap-2 ms-auto">
        <span class="small d-none d-sm-inline">
            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
            <span class="badge {{ auth()->user()->isAdmin() ? 'bg-danger' : 'bg-info text-dark' }}">{{ ucfirst(auth()->user()->role) }}</span>
        </span>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button class="btn btn-outline-light btn-sm" type="submit" title="Logout">
                <i class="bi bi-box-arrow-right"></i> <span class="d-none d-md-inline">Logout</span>
            </button>
        </form>
    </div>
</header>

<div class="app-wrapper d-flex" id="appWrapper">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <aside class="app-sidebar bg-dark border-top border-secondary border-opacity-25" id="appSidebar">
        <div class="p-3">
            <div class="text-uppercase text-white-50 small fw-semibold px-2 mb-2" style="font-size: .72rem; letter-spacing: .06em;">Menu Utama</div>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('aset.*') ? 'active' : '' }}" href="{{ route('aset.index') }}">
                        <i class="bi bi-pc-display"></i><span>Aset TI</span>
                    </a>
                </li>
                @if (auth()->user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('lokasi.*') ? 'active' : '' }}" href="{{ route('lokasi.index') }}">
                        <i class="bi bi-geo-alt"></i><span>Lokasi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pemeliharaan.*') || request()->routeIs('riwayat.*') ? 'active' : '' }}" href="{{ route('pemeliharaan.index') }}">
                        <i class="bi bi-tools"></i><span>Pemeliharaan</span>
                    </a>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('label.*') ? 'active' : '' }}" href="{{ route('label.index') }}">
                        <i class="bi bi-tag"></i><span>Label</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pemeliharaan.*') ? 'active' : '' }}" href="{{ route('pemeliharaan.index') }}">
                        <i class="bi bi-clipboard2-pulse"></i><span>Laporan</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </aside>

    <main class="app-main flex-grow-1 p-3 p-md-4">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.getElementById('appWrapper');
    const toggleBtn = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');
    const isDesktop = () => window.matchMedia('(min-width: 992px)').matches;

    if (isDesktop() && localStorage.getItem('sidebarCollapsed') === '1') {
        wrapper.classList.add('sidebar-collapsed');
    }

    toggleBtn?.addEventListener('click', () => {
        if (isDesktop()) {
            const collapsed = wrapper.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', collapsed ? '1' : '0');
        } else {
            wrapper.classList.toggle('sidebar-open');
        }
    });

    backdrop?.addEventListener('click', () => {
        wrapper.classList.remove('sidebar-open');
    });
});
</script>
@stack('scripts')
</body>
</html>
