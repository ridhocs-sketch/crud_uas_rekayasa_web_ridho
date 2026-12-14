@extends('layouts.app')

@section('title', 'Beranda - Perpustakaan Digital')

@section('content')
@php
    $bukuUnggulan = $bukuTerbaru->first();
    $resolveCover = function ($item) {
        if (!empty($item->gambar)) {
            if (file_exists(public_path('uploads/buku/' . $item->gambar))) {
                return asset('uploads/buku/' . $item->gambar);
            }
            if (file_exists(public_path('uploads/' . $item->gambar))) {
                return asset('uploads/' . $item->gambar);
            }
        }
        return null;
    };
@endphp

<style>
    .lib-page {
        --ink: #171B24;
        --muted: #5C6475;
        --paper: #FAF8F5;
        --surface: #FFFFFF;
        --line: #E5E0D8;
        --cobalt: #1648C7;
        --cobalt-dark: #103699;
        --amber: #F2B705;
        color: var(--ink);
    }

    .lib-hero {
        background-color: var(--paper);
        border: 1px solid var(--line);
        border-radius: 20px;
        padding: 36px 32px;
    }

    .lib-hero-title {
        font-size: clamp(1.9rem, 3.6vw, 2.85rem);
        font-weight: 800;
        line-height: 1.12;
        letter-spacing: -0.025em;
        color: var(--ink);
    }

    .lib-btn-primary {
        background-color: var(--cobalt);
        color: #FFFFFF;
        border: 1px solid var(--cobalt);
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.92rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .lib-btn-primary:hover {
        background-color: var(--cobalt-dark);
        border-color: var(--cobalt-dark);
        color: #FFFFFF;
    }

    .lib-btn-secondary {
        background-color: var(--surface);
        color: var(--ink);
        border: 1px solid var(--line);
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.92rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .lib-btn-secondary:hover {
        border-color: var(--ink);
        color: var(--ink);
    }

    .lib-featured-card {
        background-color: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 20px;
    }

    .lib-featured-cover {
        width: 92px;
        height: 128px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid var(--line);
        flex-shrink: 0;
    }

    .lib-featured-placeholder {
        width: 92px;
        height: 128px;
        border-radius: 8px;
        border: 1px solid var(--line);
        background-color: var(--paper);
        color: var(--muted);
        font-size: 0.75rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 8px;
        flex-shrink: 0;
    }

    .lib-meta-strip {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-top: 24px;
        margin-bottom: 40px;
    }

    .lib-meta-box {
        background-color: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 18px 20px;
    }

    .lib-catalog-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        background-color: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        text-decoration: none;
        color: inherit;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .lib-catalog-row:hover {
        border-color: var(--cobalt);
        background-color: var(--paper);
        color: inherit;
    }

    .lib-index-num {
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--cobalt);
        min-width: 28px;
    }

    .lib-thumb-sm {
        width: 44px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--line);
        flex-shrink: 0;
    }

    .lib-thumb-placeholder {
        width: 44px;
        height: 60px;
        border-radius: 6px;
        border: 1px solid var(--line);
        background-color: var(--paper);
        color: var(--muted);
        font-size: 0.65rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .lib-year-tag {
        background-color: #FFF6D6;
        color: #6E5000;
        border: 1px solid #F2B705;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 0.8rem;
        font-weight: 600;
        white-space: nowrap;
    }

    @media (max-width: 767.98px) {
        .lib-hero {
            padding: 24px 20px;
        }
        .lib-meta-strip {
            grid-template-columns: 1fr;
            margin-bottom: 28px;
        }
        .lib-catalog-row {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="lib-page">
    {{-- Hero Asimetris --}}
    <section class="lib-hero">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <h1 class="lib-hero-title mb-3">
                    Perpustakaan Digital untuk Akses Koleksi Terbuka
                </h1>
                <p class="mb-4" style="color: var(--muted); font-size: 0.98rem; max-width: 560px;">
                    Telusuri katalog buku perpustakaan secara langsung tanpa login, atau kelola pembaruan data koleksi dan laporan PDF melalui panel petugas.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('koleksi') }}" class="lib-btn-primary">Lihat Koleksi</a>
                    <a href="{{ route('layanan') }}" class="lib-btn-secondary">Info Layanan</a>
                </div>
            </div>

            <div class="col-lg-5">
                @if ($bukuUnggulan)
                    @php $featuredCover = $resolveCover($bukuUnggulan); @endphp
                    <div class="lib-featured-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small fw-semibold" style="color: var(--cobalt);">{{ $bukuUnggulan->id_buku }}</span>
                            <span class="lib-year-tag">{{ $bukuUnggulan->tahun_terbit }}</span>
                        </div>
                        <div class="d-flex gap-3 align-items-start">
                            @if ($featuredCover)
                                <img src="{{ $featuredCover }}"
                                     width="92"
                                     height="128"
                                     fetchpriority="high"
                                     class="lib-featured-cover"
                                     alt="{{ $bukuUnggulan->judul_buku }}">
                            @else
                                <div class="lib-featured-placeholder">Tanpa Sampul</div>
                            @endif
                            <div class="min-w-0">
                                <div class="fw-bold fs-6 mb-1">{{ $bukuUnggulan->judul_buku }}</div>
                                <div class="small mb-1" style="color: var(--muted);">{{ $bukuUnggulan->penulis }}</div>
                                <div class="small mb-3" style="color: var(--muted);">{{ $bukuUnggulan->penerbit }}</div>
                                <a href="{{ route('koleksi.show', $bukuUnggulan) }}"
                                   class="small fw-semibold text-decoration-none"
                                   style="color: var(--cobalt);">
                                    Buka detail buku
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="lib-featured-card">
                        <div class="fw-semibold mb-1">Katalog Siap Digunakan</div>
                        <p class="small mb-0" style="color: var(--muted);">
                            Belum ada buku yang ditambahkan. Masuk ke halaman admin untuk mulai mengisi data koleksi.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Ringkasan Fakta & Pencarian Cepat --}}
    <section class="lib-meta-strip">
        <div class="lib-meta-box">
            <div class="small" style="color: var(--muted);">Total Judul Buku</div>
            <div class="fs-2 fw-bold mt-1" style="color: var(--cobalt);">{{ $totalBuku }}</div>
        </div>

        <div class="lib-meta-box">
            <div class="small" style="color: var(--muted);">Akses Publik</div>
            <div class="fw-semibold mt-1" style="font-size: 0.95rem;">
                Pencarian dan daftar koleksi terbuka langsung tanpa login
            </div>
        </div>

        <div class="lib-meta-box">
            <form action="{{ route('koleksi') }}" method="GET" class="d-flex flex-column gap-2">
                <label for="homeSearch" class="small m-0" style="color: var(--muted);">Cari Judul / Penulis / ID</label>
                <div class="d-flex gap-2">
                    <input id="homeSearch"
                           type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Ketik kata kunci..."
                           class="form-control form-control-sm"
                           style="border-color: var(--line);">
                    <button type="submit" class="btn btn-sm fw-semibold text-white px-3" style="background-color: var(--cobalt);">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Koleksi Terbaru --}}
    <section>
        <div class="d-flex justify-content-between align-items-baseline mb-3">
            <h2 class="h4 fw-bold mb-0" style="letter-spacing: -0.015em;">Koleksi Terbaru</h2>
            <a href="{{ route('koleksi') }}" class="small fw-semibold text-decoration-none" style="color: var(--cobalt);">
                Semua koleksi
            </a>
        </div>

        <div class="d-flex flex-column gap-2">
            @forelse ($bukuTerbaru as $index => $item)
                @php $coverUrl = $resolveCover($item); @endphp
                <a href="{{ route('koleksi.show', $item) }}" class="lib-catalog-row">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <span class="lib-index-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}"
                                 width="44"
                                 height="60"
                                 loading="lazy"
                                 class="lib-thumb-sm"
                                 alt="{{ $item->judul_buku }}">
                        @else
                            <div class="lib-thumb-placeholder">-</div>
                        @endif
                        <div class="min-w-0">
                            <div class="fw-bold text-truncate" style="font-size: 0.98rem;">{{ $item->judul_buku }}</div>
                            <div class="small" style="color: var(--muted);">
                                {{ $item->id_buku }} &bull; {{ $item->penulis }} &bull; {{ $item->penerbit }}
                            </div>
                        </div>
                    </div>

                    <span class="lib-year-tag">{{ $item->tahun_terbit }}</span>
                </a>
            @empty
                <div class="lib-meta-box text-center" style="color: var(--muted);">
                    Belum ada koleksi buku. Tambahkan data melalui menu admin setelah login.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection