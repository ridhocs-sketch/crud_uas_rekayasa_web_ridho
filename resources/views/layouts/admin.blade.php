<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Perpustakaan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --brand-blue: #0055ff;
            --brand-blue-dark: #0042cc;
            --surface-bg: #f6f8fc;
            --card-border: #edf1f7;
            --text-muted-soft: #7c8596;
        }

        body {
            background-color: var(--surface-bg);
            color: #1e2430;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
            margin: 0;
        }

        .admin-shell {
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Biru Kiri */
        .admin-sidebar {
            width: 240px;
            min-width: 240px;
            background: linear-gradient(180deg, #005bff 0%, #0044d6 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 28px 0 24px 18px;
            box-shadow: 4px 0 24px rgba(0, 68, 214, 0.08);
        }

        .admin-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            padding: 0 12px 28px 12px;
            display: block;
            letter-spacing: -0.01em;
        }

        .admin-nav-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            color: rgba(255, 255, 255, 0.88);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 999px 0 0 999px;
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .admin-nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.12);
        }

        .admin-nav-link.active {
            background-color: #ffffff;
            color: var(--brand-blue);
            font-weight: 600;
            box-shadow: -4px 4px 16px rgba(0, 34, 110, 0.08);
        }

        .admin-sidebar-footer {
            padding: 16px 18px 0 12px;
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.75);
        }

        .admin-sidebar-footer a {
            color: #ffffff;
            text-decoration: none;
        }

        .admin-sidebar-footer a:hover {
            text-decoration: underline;
        }

        /* Konten Utama Putih */
        .admin-main {
            flex: 1;
            background-color: #ffffff;
            padding: 28px 36px;
            min-width: 0;
        }

        .admin-topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 18px;
            margin-bottom: 20px;
        }

        .admin-topbar-link {
            color: var(--text-muted-soft);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
        }

        .admin-topbar-link:hover {
            color: var(--brand-blue);
        }

        /* Kartu & Baris Tabel Bergaya Gambar 1 */
        .soft-card {
            background: #ffffff;
            border: 1px solid var(--card-border);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(24, 39, 75, 0.04);
        }

        .floating-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .floating-table thead th {
            border: none;
            background: transparent;
            color: #8b93a5;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 4px 16px;
            white-space: nowrap;
        }

        .floating-table tbody tr {
            background-color: #ffffff;
            box-shadow: 0 4px 16px rgba(24, 39, 75, 0.045);
            transition: transform 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
        }

        .floating-table tbody tr td {
            border-top: 1px solid #f0f3f8;
            border-bottom: 1px solid #f0f3f8;
            padding: 13px 16px;
            vertical-align: middle;
            font-size: 0.88rem;
        }

        .floating-table tbody tr td:first-child {
            border-left: 1px solid #f0f3f8;
            border-radius: 12px 0 0 12px;
        }

        .floating-table tbody tr td:last-child {
            border-right: 1px solid #f0f3f8;
            border-radius: 0 12px 12px 0;
        }

        .floating-table tbody tr:hover {
            background-color: var(--brand-blue);
            box-shadow: 0 10px 24px rgba(0, 85, 255, 0.24);
            transform: translateY(-1px);
        }

        .floating-table tbody tr:hover td,
        .floating-table tbody tr:hover td * {
            color: #ffffff !important;
            border-color: var(--brand-blue) !important;
        }

        @media (max-width: 767.98px) {
            .admin-shell {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
                min-width: 100%;
                padding: 16px;
                border-radius: 0;
            }
            .admin-nav-link {
                border-radius: 10px;
            }
            .admin-main {
                padding: 20px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                    Perpustakaan
                </a>

                <ul class="admin-nav-list">
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                           class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.buku.index') }}"
                           class="admin-nav-link {{ request()->routeIs('admin.buku.index') ? 'active' : '' }}">
                            <span>Data Buku</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.buku.create') }}"
                           class="admin-nav-link {{ request()->routeIs('admin.buku.create') ? 'active' : '' }}">
                            <span>Tambah Buku</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="admin-sidebar-footer">
                <div class="mb-2">Admin Perpustakaan</div>
                <div class="d-flex gap-3">
                    <a href="{{ route('home') }}">Beranda Web</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 text-white text-decoration-none" style="font-size: 0.82rem;">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="admin-main">
            <div class="admin-topbar">
                <a href="{{ route('home') }}" class="admin-topbar-link">Beranda Web</a>

                <div class="dropdown">
                    <button class="btn btn-sm btn-light border-0 bg-transparent fw-semibold text-dark dropdown-toggle p-0"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Admin Perpustakaan
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li>
                            <a class="dropdown-item small" href="{{ route('admin.buku.index') }}">Kelola Data Buku</a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item small text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>