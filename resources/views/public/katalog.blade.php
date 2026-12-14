@extends('layouts.app')

@section('title', 'Koleksi Buku - Perpustakaan Digital')

@section('content')
@php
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
    .kat-page {
        --ink: #171B24;
        --muted: #5C6475;
        --paper: #FAF8F5;
        --surface: #FFFFFF;
        --line: #E5E0D8;
        --cobalt: #1648C7;
        --cobalt-dark: #103699;
        color: var(--ink);
    }

    .kat-header {
        background-color: var(--paper);
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 28px;
        margin-bottom: 24px;
    }

    .kat-title {
        font-size: clamp(1.5rem, 2.8vw, 2.15rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--ink);
        margin: 0 0 6px 0;
    }

    .kat-search-wrap {
        display: flex;
        gap: 8px;
        width: 100%;
        max-width: 440px;
    }

    .kat-search-input {
        flex: 1;
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 0.9rem;
        background-color: var(--surface);
        color: var(--ink);
    }

    .kat-search-input:focus {
        outline: 2px solid rgba(22, 72, 199, 0.22);
        border-color: var(--cobalt);
    }

    .kat-btn-search {
        background-color: var(--cobalt);
        color: #FFFFFF;
        border: 1px solid var(--cobalt);
        border-radius: 10px;
        padding: 9px 18px;
        font-weight: 600;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    .kat-btn-search:hover {
        background-color: var(--cobalt-dark);
        border-color: var(--cobalt-dark);
        color: #FFFFFF;
    }

    .kat-card {
        background-color: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 14px;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: border-color 0.15s ease;
    }

    .kat-card:hover {
        border-color: var(--cobalt);
    }

    .kat-cover-box {
        aspect-ratio: 3 / 4;
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
        background-color: var(--paper);
        border: 1px solid var(--line);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .kat-cover-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .kat-code {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--cobalt);
    }

    .kat-year {
        background-color: #FFF6D6;
        color: #6E5000;
        border: 1px solid #F2B705;
        border-radius: 7px;
        padding: 2px 8px;
        font-size: 0.76rem;
        font-weight: 600;
    }

    .kat-book-title {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.35;
        margin: 8px 0;
        color: var(--ink);
    }

    .kat-meta {
        font-size: 0.84rem;
        color: var(--muted);
        line-height: 1.5;
    }

    .kat-detail-link {
        margin-top: auto;
        padding-top: 12px;
        font-size: 0.86rem;
        font-weight: 600;
        color: var(--cobalt);
        text-decoration: none;
    }

    .kat-detail-link:hover {
        text-decoration: underline;
        color: var(--cobalt-dark);
    }

    .kat-empty {
        background-color: var(--paper);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 36px 24px;
        text-align: center;
    }
</style>

<div class="kat-page">
    <section class="kat-header">
        <div class="row g-3 align-items-end justify-content-between">
            <div class="col-lg-6">
                <h1 class="kat-title">Katalog Data Buku Perpustakaan</h1>
                <p class="mb-2" style="color: var(--muted); font-size: 0.94rem;">
                    Daftar koleksi buku perpustakaan yang dapat diakses secara publik tanpa login.
                </p>
                <div class="small fw-medium" style="color: var(--muted);">
                    Menampilkan {{ $bukus->count() }} judul buku
                    @if (request()->filled('q'))
                        untuk pencarian <strong style="color: var(--ink);">"{{ request('q') }}"</strong>
                        &middot;
                        <a href="{{ route('koleksi') }}" class="text-decoration-none fw-semibold" style="color: var(--cobalt);">Reset</a>
                    @endif
                </div>
            </div>

            <div class="col-lg-6 d-flex justify-content-lg-end">
                <form action="{{ route('koleksi') }}" method="GET" class="kat-search-wrap">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="kat-search-input"
                           placeholder="Cari ID buku, judul, penulis, penerbit...">
                    <button type="submit" class="kat-btn-search">Cari</button>
                </form>
            </div>
        </div>
    </section>

    @if ($bukus->isNotEmpty())
        <div class="row g-3 g-md-4">
            @foreach ($bukus as $index => $buku)
                @php $coverUrl = $resolveCover($buku); @endphp
                <div class="col-sm-6 col-lg-3">
                    <article class="kat-card">
                        <a href="{{ route('koleksi.show', $buku) }}" class="kat-cover-box">
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}"
                                     width="300"
                                     height="400"
                                     @if ($index < 4) fetchpriority="high" @else loading="lazy" @endif
                                     class="kat-cover-img"
                                     alt="{{ $buku->judul_buku }}">
                            @else
                                <span class="small fw-semibold" style="color: var(--muted);">Tanpa Sampul</span>
                            @endif
                        </a>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="kat-code">{{ $buku->id_buku }}</span>
                            <span class="kat-year">{{ $buku->tahun_terbit }}</span>
                        </div>

                        <h2 class="kat-book-title">{{ $buku->judul_buku }}</h2>

                        <div class="kat-meta">
                            <div>Penulis: <span style="color: var(--ink);">{{ $buku->penulis }}</span></div>
                            <div>Penerbit: <span style="color: var(--ink);">{{ $buku->penerbit }}</span></div>
                        </div>

                        <a href="{{ route('koleksi.show', $buku) }}" class="kat-detail-link">
                            Lihat detail buku
                        </a>
                    </article>
                </div>
            @endforeach
        </div>
    @else
        <div class="kat-empty">
            <div class="fw-bold fs-6 mb-1">Koleksi tidak ditemukan</div>
            <p class="small mb-3" style="color: var(--muted);">
                @if (request()->filled('q'))
                    Tidak ada buku yang cocok dengan kata kunci "{{ request('q') }}". Coba istilah lain atau reset pencarian.
                @else
                    Belum ada data buku yang tersedia di katalog publik saat ini.
                @endif
            </p>
            @if (request()->filled('q'))
                <a href="{{ route('koleksi') }}" class="kat-btn-search text-decoration-none d-inline-block">
                    Tampilkan Semua Koleksi
                </a>
            @endif
        </div>
    @endif
</div>
@endsection