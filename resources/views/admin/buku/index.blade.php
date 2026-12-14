@extends('layouts.admin')

@section('title', 'Kelola Data Buku Perpustakaan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">Data Buku Perpustakaan</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.buku.exportPdf') }}" class="btn btn-danger btn-sm">
            Export PDF
        </a>
        <a href="{{ route('admin.buku.create') }}" class="btn btn-primary btn-sm">
            Tambah Buku
        </a>
    </div>
</div>

<div class="card border bg-white">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID Buku</th>
                        <th>Gambar</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th style="width: 175px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bukus as $buku)
                        @php
                            $gambarUrl = null;
                            if (!empty($buku->gambar)) {
                                if (file_exists(public_path('uploads/buku/' . $buku->gambar))) {
                                    $gambarUrl = asset('uploads/buku/' . $buku->gambar);
                                } elseif (file_exists(public_path('uploads/' . $buku->gambar))) {
                                    $gambarUrl = asset('uploads/' . $buku->gambar);
                                }
                            }
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $buku->id_buku }}</td>
                            <td>
                                @if ($gambarUrl)
                                    <img src="{{ $gambarUrl }}"
                                         class="book-cover-thumb rounded border"
                                         style="width: 44px; height: 60px; object-fit: cover;"
                                         alt="{{ $buku->judul_buku }}">
                                @else
                                    <span class="text-muted small">Tidak ada</span>
                                @endif
                            </td>
                            <td>{{ $buku->judul_buku }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>{{ $buku->penerbit }}</td>
                            <td>{{ $buku->tahun_terbit }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.buku.show', $buku) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                    <a href="{{ route('admin.buku.edit', $buku) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.buku.destroy', $buku) }}" method="POST"
                                          onsubmit="return confirm('Yakin hapus data buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data buku.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection