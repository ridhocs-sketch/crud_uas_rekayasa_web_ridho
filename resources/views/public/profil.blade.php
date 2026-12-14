@extends('layouts.app')

@section('title', 'Profil Developer - Perpustakaan Digital')

@section('content')
@php
    $fotoDeveloper = null;
    $publicRoot = public_path();
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $candidates = [];

    if (is_dir($publicRoot)) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($publicRoot, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $fileInfo) {
            if (!$fileInfo->isFile()) {
                continue;
            }

            $ext = strtolower($fileInfo->getExtension());
            if (!in_array($ext, $allowedExt, true)) {
                continue;
            }

            $relativePath = str_replace('\\', '/', ltrim(str_replace($publicRoot, '', $fileInfo->getPathname()), '\\/'));

            if (str_starts_with($relativePath, 'uploads/buku/') || str_starts_with($relativePath, 'build/')) {
                continue;
            }

            $candidates[] = $relativePath;
        }
    }

    $priorityKeywords = ['profil', 'profile', 'developer', 'dev', 'foto', 'photo', 'avatar', 'ridho'];
    foreach ($candidates as $rel) {
        $lower = strtolower($rel);
        foreach ($priorityKeywords as $kw) {
            if (str_contains($lower, $kw)) {
                $fotoDeveloper = asset($rel);
                break 2;
            }
        }
    }

    if (!$fotoDeveloper && !empty($candidates)) {
        $fotoDeveloper = asset($candidates[0]);
    }

    $totalJudul = \App\Models\Buku::count();
@endphp

<style>
    html,
    body,
    main {
        background-color: #070C14 !important;
        color: #F1F5F9 !important;
    }

    .port-dark-shell {
        --bg-surface: #0B1320;
        --bg-panel: #101B2E;
        --line-soft: #1E2E48;
        --text-primary: #F8FAFC;
        --text-secondary: #94A3B8;
        --accent-blue: #1D8FE1;
        --accent-blue-hover: #1577C0;
        background-color: var(--bg-surface);
        border: 1px solid var(--line-soft);
        border-radius: 20px;
        padding: 36px 32px 28px 32px;
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.42);
    }

    .port-avatar-wrap {
        position: relative;
        width: 240px;
        aspect-ratio: 4 / 5;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .port-avatar-ring {
        position: absolute;
        inset: 10px -8px -6px 12px;
        border-radius: 36% 64% 58% 42% / 44% 38% 62% 56%;
        background-color: rgba(29, 143, 225, 0.22);
        border: 1px solid rgba(29, 143, 225, 0.45);
        z-index: 0;
    }

    .port-avatar-img {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        border-radius: 18px;
        border: 2px solid var(--accent-blue);
        background-color: var(--bg-panel);
        display: block;
    }

    .port-greeting {
        font-size: 0.92rem;
        color: var(--text-secondary);
        font-weight: 500;
        margin-bottom: 4px;
    }

    .port-name {
        font-size: clamp(1.65rem, 3.2vw, 2.35rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.15;
        color: var(--text-primary);
        margin: 0 0 8px 0;
    }

    .port-role {
        font-size: clamp(1rem, 1.8vw, 1.25rem);
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 14px;
    }

    .port-role span {
        color: var(--accent-blue);
    }

    .port-bio {
        font-size: 0.92rem;
        line-height: 1.65;
        color: var(--text-secondary);
        max-width: 540px;
        margin-bottom: 20px;
    }

    .port-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 24px;
        background-color: var(--bg-panel);
        border: 1px solid var(--line-soft);
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 22px;
    }

    .port-meta-label {
        font-size: 0.76rem;
        color: var(--text-secondary);
        display: block;
    }

    .port-meta-val {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .port-btn-primary {
        background-color: var(--accent-blue);
        color: #FFFFFF;
        border: 1px solid var(--accent-blue);
        border-radius: 8px;
        padding: 9px 20px;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }

    .port-btn-primary:hover {
        background-color: var(--accent-blue-hover);
        border-color: var(--accent-blue-hover);
        color: #FFFFFF;
    }

    .port-btn-outline {
        background-color: transparent;
        color: var(--text-primary);
        border: 1px solid #33496B;
        border-radius: 8px;
        padding: 9px 18px;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }

    .port-btn-outline:hover {
        border-color: var(--accent-blue);
        color: #FFFFFF;
    }

    .port-stats-bar {
        margin-top: 32px;
        padding-top: 22px;
        border-top: 1px solid var(--line-soft);
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .port-stat-item {
        padding-right: 12px;
        border-right: 1px solid var(--line-soft);
    }

    .port-stat-item:last-child {
        border-right: none;
    }

    .port-stat-num {
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.1;
    }

    .port-stat-desc {
        font-size: 0.78rem;
        color: var(--text-secondary);
        margin-top: 4px;
    }

    @media (max-width: 767.98px) {
        .port-dark-shell {
            padding: 24px 18px;
        }
        .port-avatar-wrap {
            width: 200px;
        }
        .port-meta-grid {
            grid-template-columns: 1fr;
        }
        .port-stats-bar {
            grid-template-columns: 1fr;
        }
        .port-stat-item {
            border-right: none;
            border-bottom: 1px solid var(--line-soft);
            padding-bottom: 12px;
        }
        .port-stat-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
    }
</style>

<section class="port-dark-shell">
    <div class="row g-4 align-items-center">
        <div class="col-md-5 col-lg-4">
            <div class="port-avatar-wrap">
                <div class="port-avatar-ring"></div>
                @if ($fotoDeveloper)
                    <img src="{{ $fotoDeveloper }}"
                         width="240"
                         height="300"
                         fetchpriority="high"
                         class="port-avatar-img"
                         alt="Muhammad Ridho Cahyo Sudianto">
                @else
                    <div class="port-avatar-img d-flex flex-column align-items-center justify-content-center p-3 text-center">
                        <span class="fw-bold fs-4 mb-1" style="color: var(--accent-blue);">MRCS</span>
                        <span class="small" style="color: var(--text-secondary);">Muhammad Ridho Cahyo Sudianto</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-7 col-lg-8">
            <div class="port-greeting">Profil Developer</div>
            <h1 class="port-name">Muhammad Ridho Cahyo Sudianto</h1>
            <div class="port-role">Pengembang <span>Data Buku Perpustakaan</span></div>
            <p class="port-bio">
                Mahasiswa Sistem Informasi S-1 Universitas Pamulang yang membangun aplikasi katalog buku publik, manajemen data petugas, dan ekspor laporan PDF.
            </p>

            <div class="port-meta-grid">
                <div>
                    <span class="port-meta-label">Program Studi</span>
                    <span class="port-meta-val">Sistem Informasi S-1 &mdash; Universitas Pamulang</span>
                </div>
                <div>
                    <span class="port-meta-label">Judul Project</span>
                    <span class="port-meta-val">Data Buku Perpustakaan</span>
                </div>
                <div class="grid-col-span-2" style="grid-column: 1 / -1;">
                    <span class="port-meta-label">Stack Aplikasi</span>
                    <span class="port-meta-val">Laravel, MySQL, DomPDF, Bootstrap lokal (Vite)</span>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('koleksi') }}" class="port-btn-primary">Lihat Koleksi</a>
                <a href="{{ route('layanan') }}" class="port-btn-outline">Info Layanan</a>
            </div>
        </div>
    </div>

    <div class="port-stats-bar">
        <div class="port-stat-item">
            <div class="port-stat-num">{{ $totalJudul }}</div>
            <div class="port-stat-desc">Judul buku tercatat di sistem</div>
        </div>
        <div class="port-stat-item">
            <div class="port-stat-num">4</div>
            <div class="port-stat-desc">Teknologi utama stack aplikasi</div>
        </div>
        <div class="port-stat-item">
            <div class="port-stat-num">PDF</div>
            <div class="port-stat-desc">Laporan katalog siap pratinjau &amp; unduh</div>
        </div>
    </div>
</section>
@endsection