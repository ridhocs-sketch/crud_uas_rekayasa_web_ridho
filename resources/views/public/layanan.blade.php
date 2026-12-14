@extends('layouts.app')

@section('title', 'Layanan Perpustakaan')

@section('content')
<div class="p-4 bg-white rounded-3 border mb-4">
    <h1 class="h4 fw-medium mb-1">Layanan Perpustakaan</h1>
    <p class="text-muted mb-0">Informasi layanan utama yang tersedia pada sistem perpustakaan.</p>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="p-4 bg-white rounded-3 border h-100">
            <h2 class="h6 fw-medium mb-2">Katalog &amp; Pencarian Koleksi</h2>
            <p class="text-muted small mb-0">
                Pengunjung dapat menelusuri daftar buku perpustakaan berdasarkan ID buku, judul, penulis, atau penerbit tanpa perlu login.
            </p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="p-4 bg-white rounded-3 border h-100">
            <h2 class="h6 fw-medium mb-2">Pengelolaan Data &amp; Laporan PDF</h2>
            <p class="text-muted small mb-0">
                Petugas yang sudah login dapat mengelola data buku (tambah, ubah, hapus, lihat detail) serta mengunduh laporan dalam format PDF.
            </p>
        </div>
    </div>
</div>
@endsection