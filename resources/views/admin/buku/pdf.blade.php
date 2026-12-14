<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku Perpustakaan</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 13px;
            color: #111111;
            margin: 28px 36px;
        }
        h1 {
            font-size: 28px;
            font-weight: bold;
            margin: 0 0 20px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #333333;
            padding: 8px 10px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .cover-img {
            width: 68px;
            height: 46px;
            object-fit: cover;
            display: block;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <h1>Data Buku Perpustakaan</h1>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 42px;">No</th>
                <th class="text-center" style="width: 82px;">Gambar</th>
                <th style="width: 85px;">ID Buku</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th class="text-center" style="width: 64px;">Tahun</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bukus as $index => $item)
                @php
                    $imgSrc = null;
                    if (!empty($item->gambar)) {
                        foreach (['uploads/buku/' . $item->gambar, 'uploads/' . $item->gambar] as $relPath) {
                            $fullPath = public_path($relPath);
                            if (is_file($fullPath)) {
                                $imgSrc = $fullPath;
                                break;
                            }
                        }
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        @if ($imgSrc)
                            <img src="{{ $imgSrc }}" alt="{{ $item->judul_buku }}" class="cover-img">
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    <td>{{ $item->id_buku }}</td>
                    <td>{{ $item->judul_buku }}</td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ $item->penerbit }}</td>
                    <td class="text-center">{{ $item->tahun_terbit }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>