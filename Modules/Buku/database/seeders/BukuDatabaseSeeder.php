<?php

namespace Modules\Buku\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Buku\Models\Buku;

class BukuDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'judul' => 'Pengantar Literasi Digital',
                'penulis' => 'Nadia Pratama',
                'penerbit' => 'Pustaka Kampus',
                'tahun_terbit' => 2021,
                'stok' => 12,
            ],
            [
                'judul' => 'Dasar-Dasar Riset Akademik',
                'penulis' => 'Rafi Wicaksono',
                'penerbit' => 'Cendekia Press',
                'tahun_terbit' => 2020,
                'stok' => 8,
            ],
            [
                'judul' => 'Manajemen Informasi Modern',
                'penulis' => 'Sinta Maharani',
                'penerbit' => 'Pustaka Kampus',
                'tahun_terbit' => 2022,
                'stok' => 6,
            ],
            [
                'judul' => 'Etika dan Komunikasi Ilmiah',
                'penulis' => 'Bagas Santoso',
                'penerbit' => 'Cendekia Press',
                'tahun_terbit' => 2019,
                'stok' => 10,
            ],
            [
                'judul' => 'Pengelolaan Koleksi Perpustakaan',
                'penulis' => 'Maya Permata',
                'penerbit' => 'Literasi Nusantara',
                'tahun_terbit' => 2023,
                'stok' => 5,
            ],
        ];

        foreach ($books as $book) {
            Buku::query()->updateOrCreate(['judul' => $book['judul']], $book);
        }
    }
}
