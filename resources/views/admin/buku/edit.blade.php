@extends('layouts.admin')

@section('title', 'Edit Data Buku')

@section('content')
@php
    $gambarPath = null;
    if (!empty($buku->gambar)) {
        if (file_exists(public_path('uploads/buku/' . $buku->gambar))) {
            $gambarPath = 'uploads/buku/' . $buku->gambar;
        } elseif (file_exists(public_path('uploads/' . $buku->gambar))) {
            $gambarPath = 'uploads/' . $buku->gambar;
        }
    }
@endphp

<div class="card border bg-white">
    <div class="card-header bg-white fw-medium py-3">Edit Data Buku Perpustakaan</div>
    <div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger border mb-4">
                <div class="fw-medium mb-1">Periksa kembali inputan kamu:</div>
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.buku.update', $buku) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="id_buku" class="form-label">ID Buku *</label>
                    <input id="id_buku" type="text" name="id_buku" value="{{ old('id_buku', $buku->id_buku) }}"
                           class="form-control @error('id_buku') is-invalid @enderror" required>
                    @error('id_buku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit *</label>
                    <input id="tahun_terbit" type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                           class="form-control @error('tahun_terbit') is-invalid @enderror"
                           min="1900" max="{{ date('Y') }}" required>
                    @error('tahun_terbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="judul_buku" class="form-label">Judul Buku *</label>
                    <input id="judul_buku" type="text" name="judul_buku" value="{{ old('judul_buku', $buku->judul_buku) }}"
                           class="form-control @error('judul_buku') is-invalid @enderror" required>
                    @error('judul_buku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="penulis" class="form-label">Penulis *</label>
                    <input id="penulis" type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}"
                           class="form-control @error('penulis') is-invalid @enderror" required>
                    @error('penulis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="penerbit" class="form-label">Penerbit *</label>
                    <input id="penerbit" type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}"
                           class="form-control @error('penerbit') is-invalid @enderror" required>
                    @error('penerbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="gambar" class="form-label">Ganti Gambar Sampul (Opsional)</label>
                    <input id="gambar" type="file" name="gambar"
                           class="form-control @error('gambar') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png,.webp,image/*">
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($gambarPath)
                        <div class="mt-2 d-flex align-items-center gap-2">
                            <img src="{{ asset($gambarPath) }}" class="book-cover-thumb border" alt="{{ $buku->judul_buku }}">
                            <span class="small text-muted">Cover saat ini</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-dark">Update</button>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection