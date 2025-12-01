<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use Illuminate\Support\Facades\Storage;

class FixMissingCoversSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all image files in public/images
        $imageFiles = glob(public_path('images') . '/*');
        $normalizedFiles = [];

        foreach ($imageFiles as $file) {
            $filename = basename($file);
            $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
            $normalized = $this->normalizeString($nameWithoutExt);
            $normalizedFiles[$normalized] = $filename;
        }

        // Get all books with null or empty cover
        $bukus = Buku::whereNull('cover')->orWhere('cover', '')->get();

        foreach ($bukus as $buku) {
            $normalizedTitle = $this->normalizeString($buku->judul);
            $matchedFile = null;

            // Check for match
            foreach ($normalizedFiles as $normFile => $originalFile) {
                if (str_contains($normalizedTitle, $normFile) || str_contains($normFile, $normalizedTitle)) {
                    $matchedFile = $originalFile;
                    break;
                }
            }

            if ($matchedFile) {
                $buku->cover = $matchedFile;
                $buku->save();
                echo "Updated: {$buku->judul} → {$matchedFile}\n";
            } else {
                $buku->cover = 'default-cover.png';
                $buku->save();
                echo "No match: {$buku->judul} → default-cover.png\n";
            }
        }
    }

    /**
     * Normalize string: remove punctuation, lowercase, replace spaces with underscores or remove.
     */
    private function normalizeString($string)
    {
        // Remove punctuation and convert to lowercase
        $normalized = preg_replace('/[^\w\s]/', '', $string);
        $normalized = strtolower($normalized);
        // Replace spaces with underscores for consistency
        $normalized = str_replace(' ', '_', $normalized);
        return $normalized;
    }
}
