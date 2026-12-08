<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = collect([
            'Fiksi',
            'Pendidikan',
            'Sejarah',
            'Teknologi',
            'Anak',
        ])->mapWithKeys(function (string $name): array {
            $category = Category::firstOrCreate(['name' => $name]);

            return [$name => $category->id];
        });

        $books = [
            ['BK-001', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 12, 'Fiksi'],
            ['BK-002', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 1980, 8, 'Sejarah'],
            ['BK-003', 'Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 15, 'Pendidikan'],
            ['BK-004', 'Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2019, 6, 'Pendidikan'],
            ['BK-005', 'Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, 9, 'Fiksi'],
            ['BK-006', 'Belajar Pemrograman Web', 'Budi Raharjo', 'Informatika', 2022, 4, 'Teknologi'],
            ['BK-007', 'Si Kancil dan Buaya', 'Tim Cerita Nusantara', 'Elex Media Komputindo', 2020, 18, 'Anak'],
        ];

        foreach ($books as [$code, $title, $author, $publisher, $year, $stock, $category]) {
            Book::firstOrCreate(
                ['kode_buku' => $code],
                [
                    'judul' => $title,
                    'penulis' => $author,
                    'penerbit' => $publisher,
                    'tahun_terbit' => $year,
                    'stok' => $stock,
                    'category_id' => $categories[$category],
                ],
            );
        }

        User::firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => 'password',
        ]);
    }
}
