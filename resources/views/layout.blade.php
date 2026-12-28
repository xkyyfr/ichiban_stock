<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Ichiban Stock')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --jp-red: #E60012;
            --jp-red-hover: #c4000f;
            --jp-sakura: #F48FB1;
            --jp-sakura-soft: #fde8ef;
            --jp-gold: #F4C430;
            --jp-gold-soft: #fff6d6;
            --jp-cream: #FFF8F5;
            --jp-white: #FFFFFF;
            --jp-brown: #2B211F;
            --jp-muted: #786965;
            --jp-border: #f0e1dc;
        }

        body {
            background:
                radial-gradient(circle at top right, rgba(244, 143, 177, 0.25), transparent 36%),
                radial-gradient(circle at bottom left, rgba(244, 196, 48, 0.12), transparent 34%),
                var(--jp-cream);
            color: var(--jp-brown);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            margin: 0;
        }

        .brand-mark {
            color: var(--jp-red);
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }

        .brand-sub {
            font-size: 0.68rem;
            letter-spacing: 0.16em;
            color: var(--jp-muted);
            text-transform: uppercase;
            font-weight: 600;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: var(--jp-white);
            border-right: 1px solid var(--jp-border);
            flex-shrink: 0;
        }

        .nav-jp .nav-link {
            color: var(--jp-brown);
            border-radius: 12px;
            padding: 0.68rem 0.95rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 0.35rem;
            transition: 0.15s ease;
        }

        .nav-jp .nav-link:hover {
            background: var(--jp-sakura-soft);
            color: var(--jp-red);
        }

        .nav-jp .nav-link.active {
            background: var(--jp-red);
            color: var(--jp-white);
            box-shadow: 0 6px 14px rgba(230, 0, 18, 0.22);
        }

        .sakura-promo {
            background: linear-gradient(145deg, #ffe2ec 0%, #fff4f7 100%);
            border: 1px solid #f6cad9;
            border-radius: 16px;
        }

        .jp-card {
            background: var(--jp-white);
            border: 1px solid var(--jp-border);
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(43, 33, 31, 0.05);
        }

        .kpi-card {
            background: var(--jp-white);
            border: 1px solid var(--jp-border);
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(43, 33, 31, 0.04);
        }

        .kpi-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .btn-jp {
            background-color: var(--jp-red);
            border-color: var(--jp-red);
            color: var(--jp-white);
            font-weight: 600;
            border-radius: 11px;
        }

        .btn-jp:hover,
        .btn-jp:focus {
            background-color: var(--jp-red-hover);
            border-color: var(--jp-red-hover);
            color: var(--jp-white);
        }

        .btn-jp-outline {
            border: 1.5px solid var(--jp-red);
            color: var(--jp-red);
            background: var(--jp-white);
            border-radius: 11px;
            font-weight: 600;
        }

        .btn-jp-outline:hover {
            background: var(--jp-red);
            color: var(--jp-white);
        }

        .form-control,
        .form-select {
            border-color: var(--jp-border);
            background-color: #fffcfb;
            border-radius: 10px;
            color: var(--jp-brown);
            padding: 0.56rem 0.85rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--jp-sakura);
            box-shadow: 0 0 0 0.2rem rgba(244, 143, 177, 0.28);
            background-color: var(--jp-white);
        }

        .login-hero {
            background:
                radial-gradient(circle at 80% 18%, rgba(244, 143, 177, 0.42), transparent 45%),
                radial-gradient(circle at 18% 85%, rgba(244, 196, 48, 0.2), transparent 40%),
                linear-gradient(155deg, #ffe6ef 0%, #fff2eb 58%, #fff8f5 100%);
        }

        .table-jp thead th {
            background-color: #fdf2ee;
            color: var(--jp-brown);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--jp-border);
            padding: 0.8rem 0.75rem;
        }

        .table-jp tbody td {
            padding: 0.8rem 0.75rem;
            border-color: #f6ebe7;
            vertical-align: middle;
        }

        .badge-kategori {
            background-color: var(--jp-sakura-soft);
            color: #8f2148;
            font-weight: 600;
            border: 1px solid #f7cddc;
        }

        .badge-aman {
            background-color: #e6f6ec;
            color: #166534;
            border: 1px solid #bbf7d0;
            font-weight: 600;
        }

        .badge-tipis {
            background-color: var(--jp-gold-soft);
            color: #854d0e;
            border: 1px solid #f4c430;
            font-weight: 600;
        }

        .badge-habis {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
            font-weight: 600;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid var(--jp-border);
            }
        }
    </style>
</head>
<body>
@auth
    <div class="d-flex flex-column flex-md-row min-vh-100">
        <aside class="sidebar p-3 d-flex flex-column justify-content-between">
            <div>
                <div class="px-2 pt-1 pb-3 mb-3 border-bottom" style="border-color: var(--jp-border) !important;">
                    <div class="brand-mark">
                        Ichiban Stock <i class="bi bi-flower1" style="color: var(--jp-sakura); font-size: 1.05rem;"></i>
                    </div>
                    <div class="brand-sub mt-1">Inventory Admin</div>
                </div>

                <nav class="nav flex-column nav-jp">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i> Dashboard
                    </a>
                    <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam-fill"></i> Kelola Barang
                    </a>
                </nav>

                <div class="sakura-promo p-3 mt-4 d-none d-md-block">
                    <div class="fw-bold small mb-1" style="color: var(--jp-brown);">
                        <i class="bi bi-flower1 me-1" style="color: var(--jp-red);"></i> Kelola Stok Ichiban
                    </div>
                    <p class="small mb-0" style="color: var(--jp-muted);">
                        Pantau barang dengan stok di bawah 10 agar segera restock.
                    </p>
                </div>
            </div>

            <div class="pt-3 mt-3 border-top" style="border-color: var(--jp-border) !important;">
                <div class="d-flex align-items-center gap-2 px-2 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                         style="width: 36px; height: 36px; background: var(--jp-sakura-soft); color: var(--jp-red);">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="lh-sm text-truncate">
                        <div class="fw-semibold small">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ auth()->user()->email ?? '' }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-jp-outline btn-sm w-100 py-2">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-grow-1 p-3 p-md-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('isi')
        </main>
    </div>
@else
    <main class="container min-vh-100 d-flex flex-column justify-content-center align-items-center py-4">
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 w-100 mb-3" style="max-width: 920px;" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-3 w-100 mb-3" style="max-width: 920px;" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first() }}
            </div>
        @endif

        @yield('isi')
    </main>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>