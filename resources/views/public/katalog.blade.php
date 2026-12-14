@extends('layouts.app')

@section('title', 'Koleksi Buku Perpustakaan')

@section('content')
<div class="p-4 p-md-5 mb-4 bg-white rounded-3 border">
    <div class="row align-items-center g-3">
        <div class="col-md-7">
            <h1 class="h3 fw-medium mb-2">Katalog Data Buku Perpustakaan</h1>
            <p class="text-muted mb-0">
                Daftar koleksi buku perpustakaan yang dapat diakses secara publik tanpa login.
            </p>
        </div>
        <div class="col-md-5">
            <form action="{{ route('koleksi') }}" method="GET" class="input-group">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Cari ID buku, judul, penulis, penerbit...">
                <button class="btn btn-dark" type="submit">Cari</button>
                @if (request('q'))
                    <a href="{{ route('koleksi') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>
</div>

<div id="koleksi-buku" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
    @forelse ($bukus as $buku)
        @php
            $gambarPath = null;
            if (!empty($buku->gambar)) {
                if (file_exists(public_path('uploads/' . $buku->gambar))) {
                    $gambarPath = 'uploads/' . $buku->gambar;
                } elseif (file_exists(public_path('uploads/buku/' . $buku->gambar))) {
                    $gambarPath = 'uploads/buku/' . $buku->gambar;
                }
            }
        @endphp

        <div class="col">
            <div class="card h-100 border">
                <a href="{{ route('koleksi.show', $buku) }}"
                   class="text-decoration-none text-reset d-block"
                   aria-label="Lihat detail {{ $buku->judul_buku }}">
                    @if ($gambarPath)
                        <img src="{{ asset($gambarPath) }}"
                             class="card-img-top book-cover-card"
                             alt="{{ $buku->judul_buku }}">
                    @else
                        <div class="bg-secondary-subtle d-flex align-items-center justify-content-center book-cover-card text-muted">
                            <span class="small fw-medium">Tanpa Cover</span>
                        </div>
                    @endif
                </a>
                <div class="card-body">
                    <span class="badge text-bg-light border mb-2">{{ $buku->id_buku }}</span>
                    <h2 class="h6 card-title fw-medium">
                        <a href="{{ route('koleksi.show', $buku) }}"
                           class="text-decoration-none text-reset">
                            {{ $buku->judul_buku }}
                        </a>
                    </h2>
                    <p class="card-text small text-muted mb-1"><span class="fw-medium text-body">Penulis:</span> {{ $buku->penulis }}</p>
                    <p class="card-text small text-muted mb-1"><span class="fw-medium text-body">Penerbit:</span> {{ $buku->penerbit }}</p>
                    <p class="card-text small text-muted mb-0"><span class="fw-medium text-body">Tahun Terbit:</span> {{ $buku->tahun_terbit }}</p>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center">Belum ada data buku yang ditampilkan.</div>
        </div>
    @endforelse
</div>
@endsection