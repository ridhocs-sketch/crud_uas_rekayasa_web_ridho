<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Perpustakaan',
                'password' => Hash::make('admin123'),
            ]
        );

        $sampleBooks = [
            [
                'id_buku' => 'BK-001',
                'gambar' => 'Pemrograman Web Modern dengan Laravel.jpg',
                'judul_buku' => 'Pemrograman Web Modern dengan Laravel',
                'penulis' => 'Rizky Pratama',
                'penerbit' => 'Informatika Bandung',
                'tahun_terbit' => 2025,
            ],
            [
                'id_buku' => 'BK-002',
                'gambar' => 'Dasar Basis Data dan MySQL.jpg',
                'judul_buku' => 'Dasar Basis Data dan MySQL',
                'penulis' => 'Siti Aminah',
                'penerbit' => 'Andi Publisher',
                'tahun_terbit' => 2024,
            ],
            [
                'id_buku' => 'BK-003',
                'gambar' => 'Jaringan Komputer dan Administrasi Server.jpg',
                'judul_buku' => 'Jaringan Komputer dan Administrasi Server',
                'penulis' => 'Budi Santoso',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 2023,
            ],
            [
                'id_buku' => 'BK-004',
                'gambar' => 'Rekayasa Perangkat Lunak.jpg',
                'judul_buku' => 'Rekayasa Perangkat Lunak Terstruktur',
                'penulis' => 'Dewi Lestari',
                'penerbit' => 'Graha Ilmu',
                'tahun_terbit' => 2024,
            ],
            [
                'id_buku' => 'BK-005',
                'gambar' => 'Pengantar Algoritma dan Struktur Data.jpg',
                'judul_buku' => 'Pengantar Algoritma dan Struktur Data',
                'penulis' => 'Ahmad Fauzi',
                'penerbit' => 'Deepublish',
                'tahun_terbit' => 2022,
            ],
            [
                'id_buku' => 'BK-006',
                'gambar' => 'Desain Antarmuka dan Pengalaman Pengguna (UIUX).jpg',
                'judul_buku' => 'Desain Antarmuka dan Pengalaman Pengguna (UI/UX)',
                'penulis' => 'Nadia Kusuma',
                'penerbit' => 'Teknosain',
                'tahun_terbit' => 2025,
            ],
            [
                'id_buku' => 'BK-007',
                'gambar' => 'Keamanan Informasi dan Kriptografi Dasar.jpg',
                'judul_buku' => 'Keamanan Informasi dan Kriptografi Dasar',
                'penulis' => 'Hendra Wijaya',
                'penerbit' => 'Mitra Wacana Media',
                'tahun_terbit' => 2023,
            ],
            [
                'id_buku' => 'BK-008',
                'gambar' => 'Manajemen Proyek Sistem Informasi.jpg',
                'judul_buku' => 'Manajemen Proyek Sistem Informasi',
                'penulis' => 'Putri Rahmawati',
                'penerbit' => 'Salemba Infotek',
                'tahun_terbit' => 2024,
            ],
        ];
        $uploadDir = public_path('uploads');
        $files = is_dir($uploadDir) ? array_values(array_diff(scandir($uploadDir), ['.', '..'])) : [];

        foreach ($sampleBooks as $book) {
            $resolvedGambar = null;

            if (!empty($book['gambar'])) {
                if (file_exists($uploadDir . DIRECTORY_SEPARATOR . $book['gambar'])) {
                    $resolvedGambar = $book['gambar'];
                } else {
                    $targetKey = strtolower(preg_replace('/[^a-z0-9]+/i', '', pathinfo($book['gambar'], PATHINFO_FILENAME)));
                    $titleKey = strtolower(preg_replace('/[^a-z0-9]+/i', '', $book['judul_buku']));

                    foreach ($files as $file) {
                        if (!is_file($uploadDir . DIRECTORY_SEPARATOR . $file)) {
                            continue;
                        }
                        $fileKey = strtolower(preg_replace('/[^a-z0-9]+/i', '', pathinfo($file, PATHINFO_FILENAME)));
                        if ($fileKey !== '' && (
                            ($targetKey !== '' && (str_contains($targetKey, $fileKey) || str_contains($fileKey, $targetKey))) ||
                            ($titleKey !== '' && (str_contains($titleKey, $fileKey) || str_contains($fileKey, $titleKey)))
                        )) {
                            $resolvedGambar = $file;
                            break;
                        }
                    }
                }
            }

            $book['gambar'] = $resolvedGambar;
            Buku::updateOrCreate(['id_buku' => $book['id_buku']], $book);
        }
    }
}