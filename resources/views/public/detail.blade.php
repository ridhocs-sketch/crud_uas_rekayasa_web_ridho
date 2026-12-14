@extends('layouts.app')

@section('title', $buku->judul_buku . ' — Detail Buku')

@section('content')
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

<div class="mb-3">
    <a href="{{ route('koleksi') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Koleksi</a>
</div>

<div class="p-4 p-md-5 bg-white rounded-3 border">
    <div class="row align-items-start g-4">
        <div class="col-md-4 col-lg-3 text-center">
            @if ($gambarPath)
                <img src="{{ asset($gambarPath) }}"
                     alt="{{ $buku->judul_buku }}"
                     class="img-fluid rounded border bg-light p-2">
            @else
                <div class="bg-secondary-subtle border rounded d-flex align-items-center justify-content-center text-muted"
                     style="height: 280px;">
                    <span class="small fw-medium">Tanpa Cover</span>
                </div>
            @endif
        </div>

        <div class="col-md-8 col-lg-9">
            <span class="badge text-bg-light border mb-2">{{ $buku->id_buku }}</span>
            <h1 class="h4 fw-medium mb-3">{{ $buku->judul_buku }}</h1>

            <table class="table table-borderless mb-0">
                <tr>
                    <th style="width: 160px;" class="text-muted fw-normal ps-0">ID Buku</th>
                    <td class="fw-medium">{{ $buku->id_buku }}</td>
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
        </div>
    </div>
</div>
@endsection