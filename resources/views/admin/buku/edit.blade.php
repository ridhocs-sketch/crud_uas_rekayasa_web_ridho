@extends('layouts.app')

@section('title', 'Edit Data Buku')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">Edit Data Buku Perpustakaan</div>
    <div class="card-body">
        <form action="{{ route('admin.buku.update', $buku) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">ID Buku *</label>
                    <input type="text" name="id_buku" value="{{ old('id_buku', $buku->id_buku) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tahun Terbit *</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" class="form-control" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Judul Buku *</label>
                    <input type="text" name="judul_buku" value="{{ old('judul_buku', $buku->judul_buku) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Penulis *</label>
                    <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Penerbit *</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" class="form-control" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Ganti Gambar Sampul (Opsional)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    @if ($buku->gambar && file_exists(public_path('uploads/buku/' . $buku->gambar)))
                        <div class="mt-2">
                            <img src="{{ asset('uploads/buku/' . $buku->gambar) }}" class="book-cover-thumb" alt="{{ $buku->judul_buku }}">
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection