@extends('layouts.app')

@section('title', 'Profil Developer')

@section('content')
@php
    $fotoPath = null;
    $uploadDir = public_path('uploads');
    $candidates = [
        'profil-developer.jpg',
        'profil-developer.jpeg',
        'profil-developer.png',
        'profil-developer.webp',
        'foto-developer.jpg',
        'foto-developer.png',
    ];

    foreach ($candidates as $file) {
        if (file_exists($uploadDir . DIRECTORY_SEPARATOR . $file)) {
            $fotoPath = 'uploads/' . $file;
            break;
        }
    }

    if (!$fotoPath && is_dir($uploadDir)) {
        foreach (scandir($uploadDir) as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            $lower = strtolower($file);
            if (str_contains($lower, 'profil') || str_contains($lower, 'developer') || str_contains($lower, 'ridho') || str_contains($lower, 'foto')) {
                $fullPath = $uploadDir . DIRECTORY_SEPARATOR . $file;
                if (is_file($fullPath)) {
                    $fotoPath = 'uploads/' . $file;
                    break;
                }
            }
        }
    }
@endphp

<div class="p-4 p-md-5 bg-white rounded-3 border">
    <div class="row align-items-start g-4">
        <div class="col-md-4 col-lg-3 text-center text-md-start">
            @if ($fotoPath)
                <img src="{{ asset($fotoPath) }}"
                     alt="Foto Muhammad Ridho Cahyo Sudianto"
                     class="developer-photo border">
            @else
                <div class="developer-photo bg-secondary-subtle border d-flex align-items-center justify-content-center mx-auto mx-md-0 text-muted">
                    <span class="small fw-medium">Foto Profil</span>
                </div>
            @endif
        </div>

        <div class="col-md-8 col-lg-9">
            <h1 class="h4 fw-medium mb-3">Profil Developer</h1>
            <table class="table table-borderless mb-0">
                <tr>
                    <th style="width: 180px;" class="text-muted fw-normal ps-0">Nama</th>
                    <td class="fw-medium">Muhammad Ridho Cahyo Sudianto</td>
                </tr>
                <tr>
                    <th class="text-muted fw-normal ps-0">Program Studi</th>
                    <td>Sistem Informasi S-1 — Universitas Pamulang</td>
                </tr>
                <tr>
                    <th class="text-muted fw-normal ps-0">Judul Project</th>
                    <td>Data Buku Perpustakaan</td>
                </tr>
                <tr>
                    <th class="text-muted fw-normal ps-0">Stack Aplikasi</th>
                    <td>Laravel, MySQL, DomPDF, Bootstrap lokal (Vite)</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection