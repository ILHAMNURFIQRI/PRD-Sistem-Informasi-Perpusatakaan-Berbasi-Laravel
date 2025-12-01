<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class UpdateCleanCodeCoverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filename = '1762820326_download.jpg.jpeg';
        $path = public_path('images/' . $filename);

        if (! file_exists($path)) {
            $this->command->error("File images/$filename tidak ditemukan. Pastikan file sudah ada di public/images.");
            return;
        }

        // Cari berdasarkan judul atau ISBN Clean Code
        $buku = Buku::where('judul', 'Clean Code')
            ->orWhere('isbn', '978-0-13-235088-4')
            ->orWhere('isbn', '0132350882')
            ->first();

        if (! $buku) {
            $this->command->warn('Buku "Clean Code" tidak ditemukan. Tidak ada perubahan.');
            return;
        }

        $old = $buku->cover;
        $buku->cover = $filename;
        $buku->save();

        $this->command->info("Cover buku '{$buku->judul}' diperbarui dari '{$old}' menjadi '{$filename}'.");
    }
}
