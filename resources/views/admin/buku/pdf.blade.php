@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">Detail Data Buku Perpustakaan</div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-3">
                @if ($buku->gambar && file_exists(public_path('uploads/buku/' . $buku->gambar)))
                    <img src="{{ asset('uploads/buku/' . $buku->gambar) }}" class="img-fluid rounded border" alt="{{ $buku->judul_buku }}">
                @else
                    <div class="bg-light border rounded p-5 text-center text-muted">Tidak ada gambar</div>
                @endif
            </div>
            <div class="col-md-9">
                <table class="table table-borderless">
                    <tr><th style="width: 160px;">ID Buku</th><td>: {{ $buku->id_buku }}</td></tr>
                    <tr><th>Judul Buku</th><td>: {{ $buku->judul_buku }}</td></tr>
                    <tr><th>Penulis</th><td>: {{ $buku->penulis }}</td></tr>
                    <tr><th>Penerbit</th><td>: {{ $buku->penerbit }}</td></tr>
                    <tr><th>Tahun Terbit</th><td>: {{ $buku->tahun_terbit }}</td></tr>
                </table>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                <a href="{{ route('admin.buku.edit', $buku) }}" class="btn btn-warning btn-sm">Edit</a>
            </div>
        </div>
    </div>
</div>
@endsection