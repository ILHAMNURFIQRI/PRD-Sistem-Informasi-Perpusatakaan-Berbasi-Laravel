<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil kategori
        $fiksi = \App\Models\Kategori::where('nama', 'Fiksi')->first();
        $nonFiksi = \App\Models\Kategori::where('nama', 'Non-Fiksi')->first();
        $teknologi = \App\Models\Kategori::where('nama', 'Teknologi')->first();
        $bisnis = \App\Models\Kategori::where('nama', 'Bisnis & Ekonomi')->first();
        $sains = \App\Models\Kategori::where('nama', 'Sains & Matematika')->first();
        $sejarah = \App\Models\Kategori::where('nama', 'Sejarah')->first();
        $agama = \App\Models\Kategori::where('nama', 'Agama & Filsafat')->first();
        $pendidikan = \App\Models\Kategori::where('nama', 'Pendidikan')->first();

        $bukus = [
            // Kategori Fiksi
            [
                'judul' => 'Laskar Pelangi',
                'isbn' => '978-979-22-3592-1',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'stok' => 15,
                'kategori_id' => $fiksi?->id,
            ],
            [
                'judul' => 'Bumi Manusia',
                'isbn' => '978-979-8811-98-4',
                'penulis' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Hasta Mitra',
                'tahun_terbit' => 1980,
                'stok' => 10,
                'kategori_id' => $fiksi?->id,
            ],
            [
                'judul' => 'Perahu Kertas',
                'isbn' => '978-602-03-0043-9',
                'penulis' => 'Dee Lestari',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2009,
                'stok' => 12,
                'kategori_id' => $fiksi?->id,
            ],

            // Kategori Non-Fiksi
            [
                'judul' => 'Filosofi Teras',
                'isbn' => '978-602-03-7965-7',
                'penulis' => 'Henry Manampiring',
                'penerbit' => 'Kompas Gramedia',
                'tahun_terbit' => 2019,
                'stok' => 20,
                'kategori_id' => $nonFiksi?->id,
            ],
            [
                'judul' => 'Sapiens: A Brief History of Humankind',
                'isbn' => '978-0-06-231609-7',
                'penulis' => 'Yuval Noah Harari',
                'penerbit' => 'Harper',
                'tahun_terbit' => 2015,
                'stok' => 8,
                'kategori_id' => $nonFiksi?->id,
            ],

            // Kategori Teknologi
            [
                'judul' => 'Clean Code',
                'isbn' => '978-0-13-235088-4',
                'penulis' => 'Robert C. Martin',
                'penerbit' => 'Prentice Hall',
                'tahun_terbit' => 2008,
                'stok' => 25,
                'kategori_id' => $teknologi?->id,
            ],
            [
                'judul' => 'Design Patterns',
                'isbn' => '978-0-20-163361-0',
                'penulis' => 'Gang of Four',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 1994,
                'stok' => 18,
                'kategori_id' => $teknologi?->id,
            ],
            [
                'judul' => 'The Pragmatic Programmer',
                'isbn' => '978-0-13-595705-9',
                'penulis' => 'Andrew Hunt & David Thomas',
                'penerbit' => 'Addison-Wesley',
                'tahun_terbit' => 2019,
                'stok' => 22,
                'kategori_id' => $teknologi?->id,
            ],
            [
                'judul' => 'Laravel: Up & Running',
                'isbn' => '978-1-49-205364-8',
                'penulis' => 'Matt Stauffer',
                'penerbit' => "O'Reilly Media",
                'tahun_terbit' => 2019,
                'stok' => 14,
                'kategori_id' => $teknologi?->id,
            ],

            // Kategori Bisnis & Ekonomi
            [
                'judul' => 'Rich Dad Poor Dad',
                'isbn' => '978-1-61-268019-9',
                'penulis' => 'Robert Kiyosaki',
                'penerbit' => 'Plata Publishing',
                'tahun_terbit' => 1997,
                'stok' => 30,
                'kategori_id' => $bisnis?->id,
            ],
            [
                'judul' => 'The Lean Startup',
                'isbn' => '978-0-30-788791-7',
                'penulis' => 'Eric Ries',
                'penerbit' => 'Crown Business',
                'tahun_terbit' => 2011,
                'stok' => 16,
                'kategori_id' => $bisnis?->id,
            ],

            // Kategori Sains & Matematika
            [
                'judul' => 'A Brief History of Time',
                'isbn' => '978-0-55-338016-3',
                'penulis' => 'Stephen Hawking',
                'penerbit' => 'Bantam Books',
                'tahun_terbit' => 1988,
                'stok' => 10,
                'kategori_id' => $sains?->id,
            ],
            [
                'judul' => 'The Selfish Gene',
                'isbn' => '978-0-19-929114-4',
                'penulis' => 'Richard Dawkins',
                'penerbit' => 'Oxford University Press',
                'tahun_terbit' => 1976,
                'stok' => 7,
                'kategori_id' => $sains?->id,
            ],

            // Kategori Sejarah
            [
                'judul' => 'Sejarah Indonesia Modern',
                'isbn' => '978-979-01-4352-2',
                'penulis' => 'M.C. Ricklefs',
                'penerbit' => 'Gadjah Mada University Press',
                'tahun_terbit' => 2008,
                'stok' => 12,
                'kategori_id' => $sejarah?->id,
            ],
            [
                'judul' => 'Guns, Germs, and Steel',
                'isbn' => '978-0-39-331755-8',
                'penulis' => 'Jared Diamond',
                'penerbit' => 'W. W. Norton',
                'tahun_terbit' => 1997,
                'stok' => 9,
                'kategori_id' => $sejarah?->id,
            ],

            // Kategori Agama & Filsafat
            [
                'judul' => 'Negeri 5 Menara',
                'isbn' => '978-602-8811-04-5',
                'penulis' => 'Ahmad Fuadi',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2009,
                'stok' => 18,
                'kategori_id' => $agama?->id,
            ],

            // Kategori Pendidikan
            [
                'judul' => 'Pendidikan Karakter',
                'isbn' => '978-602-03-1234-5',
                'penulis' => 'Prof. Dr. H. Mulyasa',
                'penerbit' => 'Bumi Aksara',
                'tahun_terbit' => 2011,
                'stok' => 20,
                'kategori_id' => $pendidikan?->id,
            ],
            [
                'judul' => 'Metode Penelitian Pendidikan',
                'isbn' => '978-979-07-3285-9',
                'penulis' => 'Sugiyono',
                'penerbit' => 'Alfabeta',
                'tahun_terbit' => 2013,
                'stok' => 25,
                'kategori_id' => $pendidikan?->id,
            ],
        ];

        foreach ($bukus as $buku) {
            \App\Models\Buku::firstOrCreate(
                ['isbn' => $buku['isbn']],
                $buku
            );
        }

        $this->command->info('Buku berhasil di-seed!');
    }
}
