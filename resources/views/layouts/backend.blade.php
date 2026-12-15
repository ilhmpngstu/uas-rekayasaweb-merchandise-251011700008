<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - MerchEvent UNPAM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #2a3042;
            color: #a6b0cf;
            flex-shrink: 0;
        }
        .sidebar .brand-box {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            color: #fff;
        }
        .sidebar .menu-title {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6a7187;
            padding: 1rem 1.5rem 0.4rem;
            font-weight: 700;
        }
        .sidebar .nav-link {
            color: #a6b0cf;
            padding: 0.7rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.94rem;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        .sidebar .nav-link.active {
            border-left: 3px solid #556ee6;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
        }
        .content-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .table-thumb {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <!-- Desktop Sidebar -->
        <aside class="sidebar d-none d-lg-flex flex-column">
            <div class="brand-box d-flex align-items-center gap-2">
                <span class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                    <i class="bi bi-bag-check-fill"></i>
                </span>
                <div>
                    <div class="fw-bold lh-1">SI UNPAM</div>
                    <small class="text-white-50" style="font-size: 0.72rem;">MerchEvent Admin</small>
                </div>
            </div>

            <div class="menu-title">Menu Utama</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('merchandise.index', 'merchandise.show') ? 'active' : '' }}" href="{{ route('merchandise.index') }}">
                    <i class="bi bi-box-seam"></i> Data Merchandise Event
                </a>
                <a class="nav-link {{ request()->routeIs('merchandise.create') ? 'active' : '' }}" href="{{ route('merchandise.create') }}">
                    <i class="bi bi-plus-circle"></i> Tambah Merchandise
                </a>
            </nav>

            <div class="menu-title">Laporan &amp; Publik</div>
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('merchandise.export-pdf') }}">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-globe2"></i> Lihat Halaman Depan
                </a>
            </nav>

            <div class="mt-auto p-3 border-top border-secondary border-opacity-25">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-left me-1"></i>Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar">
            <div class="offcanvas-header border-bottom border-secondary">
                <h5 class="offcanvas-title fw-bold">SI UNPAM Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body p-0">
                <nav class="nav flex-column py-2">
                    <a class="nav-link text-white py-2 px-3" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                    <a class="nav-link text-white py-2 px-3" href="{{ route('merchandise.index') }}"><i class="bi bi-box-seam me-2"></i>Data Merchandise Event</a>
                    <a class="nav-link text-white py-2 px-3" href="{{ route('merchandise.create') }}"><i class="bi bi-plus-circle me-2"></i>Tambah Merchandise</a>
                    <a class="nav-link text-white py-2 px-3" href="{{ route('merchandise.export-pdf') }}"><i class="bi bi-file-earmark-pdf me-2"></i>Export PDF</a>
                    <a class="nav-link text-white py-2 px-3" href="{{ route('home') }}"><i class="bi bi-globe2 me-2"></i>Halaman Depan</a>
                </nav>
            </div>
        </div>

        <div class="content-wrapper">
            <header class="topbar py-3 px-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h1 class="h5 fw-bold mb-0 text-uppercase text-secondary">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none sm-block d-sm-block">
                        <div class="fw-semibold small">{{ Auth::user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">&#64;{{ Auth::user()->username }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi kesalahan validasi:</strong>
                        <ul class="mb-0 mt-1 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-top py-3 px-4 small text-muted d-flex justify-content-between flex-wrap gap-2">
                <span>{{ date('Y') }} &copy; Prodi Sistem Informasi S-1</span>
                <span>Universitas Pamulang &bull; NIM 251011700008</span>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    @stack('scripts')
</body>
</html>
