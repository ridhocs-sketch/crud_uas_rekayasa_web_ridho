@extends('layouts.admin')

@section('title', 'Detail Buku')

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
    <div class="card-header bg-white fw-medium py-3">Detail Data Buku Perpustakaan</div>
    <div class="card-body p-4">
        <div class="row g-4 align-items-start">
            <div class="col-md-4 col-lg-3 text-center">
                @if ($gambarPath)
                    <img src="{{ asset($gambarPath) }}" class="img-fluid rounded border bg-light p-2" alt="{{ $buku->judul_buku }}">
                @else
                    <div class="bg-secondary-subtle border rounded d-flex align-items-center justify-content-center text-muted"
                         style="height: 260px;">
                        <span class="small fw-medium">Tidak ada gambar</span>
                    </div>
                @endif
            </div>
            <div class="col-md-8 col-lg-9">
                <table class="table table-borderless mb-4">
                    <tr>
                        <th style="width: 160px;" class="text-muted fw-normal ps-0">ID Buku</th>
                        <td class="fw-medium">{{ $buku->id_buku }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal ps-0">Judul Buku</th>
                        <td class="fw-medium">{{ $buku->judul_buku }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal ps-0">Penulis</th>
                        <td>{{ $buku->penulis }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal ps-0">Penerbit</th>
                        <td>{{ $buku->penerbit }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal ps-0">Tahun Terbit</th>
                        <td>{{ $buku->tahun_terbit }}</td>
                    </tr>
                </table>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.buku.edit', $buku) }}" class="btn btn-dark btn-sm">Edit</a>
                    <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection