@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="letter-spacing: -0.02em;">Dashboard</h1>
        <p class="mb-0 small" style="color: #7c8596;">{{ $totalBuku }} buku terdaftar di perpustakaan</p>
    </div>

    <a href="{{ route('admin.buku.index') }}"
       class="btn btn-sm px-3 py-2 fw-semibold text-white rounded-3"
       style="background-color: #0055ff;">
        Data Buku
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="soft-card p-4 h-100">
            <div class="small fw-medium" style="color: #7c8596;">Total Buku Terdaftar</div>
            <div class="fs-2 fw-bold mt-1" style="color: #0055ff;">{{ $totalBuku }}</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="soft-card p-4 h-100">
            <div class="small fw-medium" style="color: #7c8596;">Buku Memiliki Cover</div>
            <div class="fs-2 fw-bold mt-1" style="color: #1e2430;">{{ $bukuBergambar }}</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="soft-card p-4 h-100">
            <div class="small fw-medium" style="color: #7c8596;">Tahun Terbit Terbaru</div>
            <div class="fs-2 fw-bold mt-1" style="color: #1e2430;">{{ $tahunTerbaru }}</div>
        </div>
    </div>
</div>

<div class="mb-2 d-flex justify-content-between align-items-center">
    <span class="fw-semibold" style="font-size: 0.95rem;">Buku Terbaru</span>
    <a href="{{ route('admin.buku.index') }}" class="small text-decoration-none fw-medium" style="color: #0055ff;">
        Lihat semua
    </a>
</div>

<div class="table-responsive">
    <table class="floating-table">
        <thead>
            <tr>
                <th>ID Buku</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Tahun Terbit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bukuTerbaru as $item)
                <tr>
                    <td class="fw-semibold">{{ $item->id_buku }}</td>
                    <td>{{ $item->judul_buku }}</td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ $item->tahun_terbit }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4" style="color: #7c8596;">Belum ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection