<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Support\Facades\Storage;

class Buku extends Model
{
    use LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'judul',
        'isbn',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'deskripsi',
        'stok',
        'cover',
        'kategori_id',
    ];

    /**
     * Get the options for logging activity.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['judul', 'isbn', 'penulis', 'penerbit', 'tahun_terbit', 'deskripsi', 'stok', 'kategori_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('Buku');
    }

    /**
     * Get the category that owns the book.
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    /**
     * Get the peminjaman records for the book.
     */
    public function peminjamen()
    {
        return $this->hasMany(Peminjaman::class);
    }

    /**
     * Get cover URL attribute
     *
     * Usage in blade: $buku->cover_url
     */
    public function getCoverUrlAttribute()
    {
        // Default fallback image
        $default = asset('images/default-cover.png');

        // No cover set
        if (empty($this->cover)) {
            return $default;
        }

        // If already a full URL
        if (filter_var($this->cover, FILTER_VALIDATE_URL)) {
            return $this->cover;
        }

        // Normalize path once
        $normalized = ltrim(str_replace('\\', '/', $this->cover), '/');

        // If stored on public disk (e.g. covers/xxx.jpg)
        try {
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($normalized)) {
                return asset('storage/' . $normalized);
            }
        } catch (\Throwable $e) {
            // Some filenames may contain characters Flysystem rejects; fallback to URL building
            return asset('storage/' . $normalized);
        }

        // If given as a public path like images/foo.jpg
        if (file_exists(public_path($normalized))) {
            return asset($normalized);
        }

        // If only filename kept for images directory
        $imagesPath = 'images/' . $normalized;
        if (file_exists(public_path($imagesPath))) {
            return asset($imagesPath);
        }

        return $default;
    }

    /**
     * Check if cover exists
     */
    public function hasCover()
    {
        return $this->cover && Storage::disk('public')->exists($this->cover);
    }
}
