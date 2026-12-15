<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MerchEvent UNPAM - Data Merchandise Event')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --indigo-btn: #4f46e5;
            --indigo-btn-hover: #4338ca;
            --wave-start: #7dd3fc;
            --wave-mid: #93c5fd;
            --wave-end: #a5b4fc;
        }

        body {
            background-color: #ffffff;
            color: #1e293b;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        [data-bs-theme="dark"] body {
            background-color: #0f172a;
            color: #e2e8f0;
        }

        .top-header-gradient {
            background: linear-gradient(90deg, #e0f2fe 0%, #eff6ff 50%, #eef2ff 100%);
            transition: background 0.25s ease;
        }

        [data-bs-theme="dark"] .top-header-gradient {
            background: linear-gradient(90deg, #0f172a 0%, #1e1b4b 55%, #1e293b 100%);
        }

        .wave-banner {
            position: relative;
            background: linear-gradient(90deg, var(--wave-start) 0%, var(--wave-mid) 48%, var(--wave-end) 100%);
            height: 92px;
            overflow: hidden;
        }

        [data-bs-theme="dark"] .wave-banner {
            background: linear-gradient(90deg, #0284c7 0%, #3b82f6 50%, #4f46e5 100%);
        }

        .wave-banner svg {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 68px;
            display: block;
        }

        .wave-fill {
            fill: #ffffff;
            transition: fill 0.25s ease;
        }

        [data-bs-theme="dark"] .wave-fill {
            fill: #0f172a;
        }

        /* Theme switch pill */
        .theme-switch {
            position: relative;
            width: 50px;
            height: 26px;
            background: #cbd5e1;
            border-radius: 999px;
            border: none;
            cursor: pointer;
            padding: 3px;
            display: inline-flex;
            align-items: center;
            transition: background-color 0.2s ease;
        }

        .theme-switch .knob {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.2);
            transition: transform 0.22s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #475569;
        }

        [data-bs-theme="dark"] .theme-switch {
            background: #4f46e5;
        }

        [data-bs-theme="dark"] .theme-switch .knob {
            transform: translateX(24px);
            color: #4f46e5;
        }

        .hero-avatar-wrap {
            width: 230px;
            height: 255px;
            border-radius: 50%;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(99, 102, 241, 0.22);
            border: 5px solid #ffffff;
            background: #f1f5f9;
        }

        [data-bs-theme="dark"] .hero-avatar-wrap {
            border-color: #1e293b;
        }

        .hero-avatar-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
        }

        .btn-indigo {
            background-color: var(--indigo-btn);
            border-color: var(--indigo-btn);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.25);
        }

        .btn-indigo:hover {
            background-color: var(--indigo-btn-hover);
            border-color: var(--indigo-btn-hover);
            color: #ffffff;
        }

        .merch-card {
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #ffffff;
        }

        [data-bs-theme="dark"] .merch-card {
            background: #1e293b;
            border-color: #334155;
        }

        .merch-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }

        .merch-thumb {
            height: 210px;
            width: 100%;
            object-fit: cover;
            background-color: #e2e8f0;
        }

        main {
            flex: 1;
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="top-header-gradient">
        <nav class="navbar navbar-expand-lg py-3">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
                    <span class="text-primary fs-3 lh-1">
                        <i class="bi bi-box-seam-fill"></i>
                    </span>
                    <div class="lh-sm">
                        <div class="fw-bold fs-6 text-body">Ilham Pangestu</div>
                        <div class="text-muted" style="font-size: 0.72rem;">Mahasiswa Unpam &bull; 251011700008</div>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="publicNavbar">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link small fw-medium" href="{{ route('home') }}#katalog-section">Katalog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link small fw-medium" href="{{ route('home') }}#event-stats">Event</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link small fw-medium" href="{{ route('home') }}#tentang-section">Tentang</a>
                        </li>
                        @auth
                            <li class="nav-item">
                                <a class="nav-link small fw-semibold text-primary" href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link small fw-semibold text-primary" href="{{ route('login') }}">Login Admin</a>
                            </li>
                        @endauth
                        <li class="nav-item ms-lg-2 d-flex align-items-center">
                            <button type="button" class="theme-switch" id="themeToggle" aria-label="Ganti Tema Gelap/Terang" title="Ganti Tema">
                                <span class="knob"><i class="bi bi-sun-fill" id="themeIcon"></i></span>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        @hasSection('wave_banner')
            @yield('wave_banner')
        @endif
    </header>

    <main>
        @if (session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer id="tentang-section" class="border-top py-4 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-muted small">
            <div>
                &copy; {{ date('Y') }} <strong>MerchEvent UNPAM</strong> &mdash; Sistem Informasi S-1, Universitas Pamulang.
            </div>
            <div>
                Ilham Pangestu &bull; NIM 251011700008 (Data Merchandise Event)
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const root = document.documentElement;
            const toggleBtn = document.getElementById('themeToggle');
            const icon = document.getElementById('themeIcon');

            function applyTheme(theme) {
                root.setAttribute('data-bs-theme', theme);
                if (icon) {
                    icon.className = theme === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
                }
            }

            const saved = localStorage.getItem('merchevent_theme') || 'light';
            applyTheme(saved);

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('merchevent_theme', next);
                    applyTheme(next);
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
