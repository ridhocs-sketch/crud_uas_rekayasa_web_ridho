@extends('layouts.app')

@section('title', 'Tambah Data Buku')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">Tambah Data Buku Perpustakaan</div>
    <div class="card-body">
        <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">ID Buku *</label>
                    <input type="text" name="id_buku" value="{{ old('id_buku') }}" class="form-control" placeholder="Contoh: BK-009" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tahun Terbit *</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit') }}" class="form-control" placeholder="Contoh: 2026" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Judul Buku *</label>
                    <input type="text" name="judul_buku" value="{{ old('judul_buku') }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Penulis *</label>
                    <input type="text" name="penulis" value="{{ old('penulis') }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Penerbit *</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit') }}" class="form-control" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Gambar Sampul (JPG, PNG, WEBP, max 2MB)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection