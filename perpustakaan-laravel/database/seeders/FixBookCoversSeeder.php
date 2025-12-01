<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class FixBookCoversSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = Buku::all();
        $updates = [];

        foreach ($books as $book) {
            $filename = $this->generateFilename($book->judul);
            $path = public_path('images/' . $filename);

            if (file_exists($path)) {
                $newCover = $filename;
            } else {
                $newCover = 'default-cover.png';
            }

            if ($book->cover !== $newCover) {
                $oldCover = $book->cover;
                $book->cover = $newCover;
                $book->save();
                $updates[] = "Updated '{$book->judul}' cover from '{$oldCover}' to '{$newCover}'";
            }
        }

        if ($updates) {
            $this->command->info('Cover updates:');
            foreach ($updates as $update) {
                $this->command->info($update);
            }
        } else {
            $this->command->info('No updates needed.');
        }
    }

    /**
     * Generate filename from book title.
     */
    private function generateFilename($title)
    {
        // Replace spaces with underscores, colons with special character
        return str_replace([' ', ':'], ['_', ''], $title) . '.jpg';
    }
}
