@extends('layouts.app')

@section('title', 'Beranda Perpustakaan')

@section('content')
<div class="p-4 p-md-5 mb-4 bg-white rounded-3 border">
    <h1 class="h3 fw-medium mb-2">Perpustakaan Digital</h1>
    <p class="text-muted mb-3">
        Akses katalog buku perpustakaan secara terbuka serta pengelolaan data buku oleh petugas.
    </p>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('koleksi') }}" class="btn btn-dark btn-sm px-3">Lihat Koleksi</a>
        <a href="{{ route('layanan') }}" class="btn btn-outline-secondary btn-sm px-3">Info Layanan</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="p-4 bg-white rounded-3 border">
            <div class="text-muted small">Total Judul Buku</div>
            <div class="h3 fw-medium mt-1 mb-0">{{ $totalBuku }}</div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="p-4 bg-white rounded-3 border">
            <div class="text-muted small">Akses Publik</div>
            <div class="fw-medium mt-1">Pencarian dan daftar koleksi dapat dibuka langsung tanpa login</div>
        </div>
    </div>
</div>

<div class="bg-white p-4 rounded-3 border">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 fw-medium mb-0">Koleksi Terbaru</h2>
        <a href="{{ route('koleksi') }}" class="small text-decoration-none">Semua koleksi</a>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3">
        @foreach ($bukuTerbaru as $buku)
            <div class="col">
                <div class="border rounded-2 p-3 h-100">
                    <div class="text-muted small mb-1">{{ $buku->id_buku }}</div>
                    <div class="fw-medium mb-1">{{ $buku->judul_buku }}</div>
                    <div class="text-muted small">{{ $buku->penulis }}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection