@extends('layouts.app')

@section('title', 'Layanan Perpustakaan - Perpustakaan Digital')

@section('content')
<style>
    .lyn-page {
        --ink: #171B24;
        --muted: #5C6475;
        --paper: #FAF8F5;
        --surface: #FFFFFF;
        --line: #E5E0D8;
        --cobalt: #1648C7;
        --cobalt-dark: #103699;
        color: var(--ink);
    }

    .lyn-hero {
        background-color: var(--paper);
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 30px 28px;
        margin-bottom: 24px;
    }

    .lyn-title {
        font-size: clamp(1.6rem, 3vw, 2.25rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 8px 0;
    }

    .lyn-btn-primary {
        background-color: var(--cobalt);
        color: #FFFFFF;
        border: 1px solid var(--cobalt);
        border-radius: 10px;
        padding: 9px 18px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .lyn-btn-primary:hover {
        background-color: var(--cobalt-dark);
        border-color: var(--cobalt-dark);
        color: #FFFFFF;
    }

    .lyn-btn-secondary {
        background-color: var(--surface);
        color: var(--ink);
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 9px 16px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .lyn-btn-secondary:hover {
        border-color: var(--ink);
        color: var(--ink);
    }

    .lyn-card-public {
        background-color: var(--surface);
        border: 1.5px solid var(--cobalt);
        border-radius: 16px;
        padding: 24px;
        height: 100%;
    }

    .lyn-card-admin {
        background-color: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 24px;
        height: 100%;
    }

    .lyn-tag-amber {
        background-color: #FFF6D6;
        color: #6E5000;
        border: 1px solid #F2B705;
        border-radius: 7px;
        padding: 3px 9px;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-block;
    }

    .lyn-tag-neutral {
        background-color: var(--paper);
        color: var(--muted);
        border: 1px solid var(--line);
        border-radius: 7px;
        padding: 3px 9px;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-block;
    }

    .lyn-flow-box {
        background-color: var(--paper);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 22px 24px;
        margin-top: 24px;
    }

    .lyn-step-num {
        font-weight: 800;
        font-size: 0.9rem;
        color: var(--cobalt);
        min-width: 28px;
    }
</style>

<div class="lyn-page">
    <section class="lyn-hero">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-lg-8">
                <h1 class="lyn-title">Layanan Perpustakaan</h1>
                <p class="mb-0" style="color: var(--muted); font-size: 0.96rem; max-width: 620px;">
                    Informasi layanan utama yang tersedia pada sistem perpustakaan untuk penelusuran koleksi publik maupun pengelolaan data oleh petugas.
                </p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('koleksi') }}" class="lyn-btn-primary">Buka Koleksi</a>
                <a href="{{ route('login') }}" class="lyn-btn-secondary">Login Admin</a>
            </div>
        </div>
    </section>

    <section class="row g-3 g-md-4">
        <div class="col-lg-6">
            <div class="lyn-card-public">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small fw-bold" style="color: var(--cobalt);">LAYANAN PUBLIK</span>
                    <span class="lyn-tag-amber">Tanpa Login</span>
                </div>
                <h2 class="h5 fw-bold mb-2">Katalog &amp; Pencarian Koleksi</h2>
                <p class="mb-3" style="color: var(--muted); font-size: 0.92rem; line-height: 1.6;">
                    Pengunjung dapat menelusuri daftar buku perpustakaan berdasarkan ID buku, judul, penulis, atau penerbit serta membuka detail masing-masing buku secara langsung tanpa perlu login.
                </p>
                <a href="{{ route('koleksi') }}" class="small fw-semibold text-decoration-none" style="color: var(--cobalt);">
                    Cari buku di katalog
                </a>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="lyn-card-admin">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small fw-bold" style="color: var(--ink);">LAYANAN PETUGAS</span>
                    <span class="lyn-tag-neutral">Wajib Login</span>
                </div>
                <h2 class="h5 fw-bold mb-2">Pengelolaan Data &amp; Laporan PDF</h2>
                <p class="mb-3" style="color: var(--muted); font-size: 0.92rem; line-height: 1.6;">
                    Petugas yang sudah login dapat mengelola data buku (tambah, ubah, hapus, lihat detail) beserta sampul bukunya serta meninjau dan mengunduh laporan data buku dalam format PDF.
                </p>
                <a href="{{ route('login') }}" class="small fw-semibold text-decoration-none" style="color: var(--cobalt);">
                    Masuk ke panel admin
                </a>
            </div>
        </div>
    </section>

    <section class="lyn-flow-box">
        <div class="fw-bold mb-3" style="font-size: 0.98rem;">Alur Penggunaan Sistem</div>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="d-flex gap-3 align-items-start">
                    <span class="lyn-step-num">01</span>
                    <div>
                        <div class="fw-semibold small mb-1">Akses Katalog Terbuka</div>
                        <p class="small mb-0" style="color: var(--muted);">
                            Buka halaman Beranda atau Koleksi untuk melihat daftar buku dan menyaring data memakai kata kunci.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex gap-3 align-items-start">
                    <span class="lyn-step-num">02</span>
                    <div>
                        <div class="fw-semibold small mb-1">Administrasi &amp; Ekspor PDF</div>
                        <p class="small mb-0" style="color: var(--muted);">
                            Login sebagai admin untuk memperbarui catatan buku dan mencetak laporan katalog ke PDF.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection