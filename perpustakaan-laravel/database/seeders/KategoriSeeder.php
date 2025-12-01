<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama' => 'Fiksi',
                'deskripsi' => 'Buku cerita fiksi, novel, dan karya sastra lainnya',
            ],
            [
                'nama' => 'Non-Fiksi',
                'deskripsi' => 'Buku berisi fakta, biografi, dan dokumentasi nyata',
            ],
            [
                'nama' => 'Teknologi',
                'deskripsi' => 'Buku tentang teknologi informasi, pemrograman, dan komputer',
            ],
            [
                'nama' => 'Bisnis & Ekonomi',
                'deskripsi' => 'Buku tentang bisnis, manajemen, dan ekonomi',
            ],
            [
                'nama' => 'Sains & Matematika',
                'deskripsi' => 'Buku ilmu pengetahuan alam, matematika, dan penelitian',
            ],
            [
                'nama' => 'Sejarah',
                'deskripsi' => 'Buku sejarah dunia, Indonesia, dan peradaban',
            ],
            [
                'nama' => 'Agama & Filsafat',
                'deskripsi' => 'Buku tentang agama, kepercayaan, dan filsafat',
            ],
            [
                'nama' => 'Pendidikan',
                'deskripsi' => 'Buku pendidikan, pembelajaran, dan metodologi',
            ],
        ];

        foreach ($kategoris as $kategori) {
            \App\Models\Kategori::firstOrCreate(
                ['nama' => $kategori['nama']],
                ['deskripsi' => $kategori['deskripsi']]
            );
        }

        $this->command->info('Kategori berhasil di-seed!');
    }
}
