<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     * Implementasi fitur pencarian dan filter (PRD 4.2)
     */
    public function index(Request $request)
    {
        $query = Buku::with('kategori');

        // Pencarian by judul
        if ($request->has('search') && $request->search != '') {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Filter by kategori
        if ($request->has('kategori_id') && $request->kategori_id != '') {
            $query->where('kategori_id', $request->kategori_id);
        }

        $bukus = $query->latest()->paginate(10);
        $kategoris = Kategori::all();

        return view('admin.bukus.index', compact('bukus', 'kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        // List some previously uploaded covers from public storage
        $covers = collect(Storage::disk('public')->files('covers'))
            ->filter(function ($file) {
                return preg_match('/\.(jpe?g|png|gif)$/i', $file);
            })
            ->map(function ($path) {
                return [
                    'url' => asset('storage/' . $path),
                    'name' => basename($path),
                ];
            })
            ->take(40)
            ->values();

        return view('admin.bukus.create', compact('kategoris', 'covers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isbn' => 'required|string|max:50|unique:bukus,isbn',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'judul.required' => 'Judul buku wajib diisi.',
            'isbn.required' => 'ISBN wajib diisi.',
            'isbn.unique' => 'ISBN sudah terdaftar.',
            'penulis.required' => 'Penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.min' => 'Tahun terbit tidak valid.',
            'tahun_terbit.max' => 'Tahun terbit tidak valid.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'cover.image' => 'File harus berupa gambar.',
            'cover.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'cover.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Handle cover upload
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $ext = strtolower($file->getClientOriginalExtension());
            $base = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $safeBase = Str::slug($base);
            $fileName = time() . '_' . ($safeBase ?: 'cover') . '.' . $ext;
            $coverPath = $file->storeAs('covers', $fileName, 'public');
            $validated['cover'] = $coverPath;
        }

        Buku::create($validated);

        return redirect()->route('bukus.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        $buku->load('kategori', 'peminjamen');
        return view('admin.bukus.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        $kategoris = Kategori::all();
        return view('admin.bukus.edit', compact('buku', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isbn' => 'required|string|max:50|unique:bukus,isbn,' . $buku->id,
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'judul.required' => 'Judul buku wajib diisi.',
            'isbn.required' => 'ISBN wajib diisi.',
            'isbn.unique' => 'ISBN sudah terdaftar.',
            'penulis.required' => 'Penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.min' => 'Tahun terbit tidak valid.',
            'tahun_terbit.max' => 'Tahun terbit tidak valid.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'cover.image' => 'File harus berupa gambar.',
            'cover.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif.',
            'cover.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Handle cover upload
        if ($request->hasFile('cover')) {
            // Delete old cover if exists (handle odd filenames safely)
            if ($buku->cover) {
                $old = ltrim(str_replace('\\', '/', $buku->cover), '/');
                try {
                    if (Storage::disk('public')->exists($old)) {
                        Storage::disk('public')->delete($old);
                    }
                } catch (\Throwable $e) {
                    // Fall back to native unlink on absolute path under storage/app/public
                    $abs = storage_path('app/public/' . $old);
                    if (is_file($abs)) {
                        @unlink($abs);
                    }
                }
            }

            $file = $request->file('cover');
            $ext = strtolower($file->getClientOriginalExtension());
            $base = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $safeBase = Str::slug($base);
            $fileName = time() . '_' . ($safeBase ?: 'cover') . '.' . $ext;
            $coverPath = $file->storeAs('covers', $fileName, 'public');
            $validated['cover'] = $coverPath;
        }

        $buku->update($validated);

        return redirect()->route('bukus.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        try {
            // Delete cover if exists
            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }

            $buku->delete();

            return redirect()->route('bukus.index')
                ->with('success', 'Buku berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('bukus.index')
                ->with('error', 'Buku tidak dapat dihapus karena masih memiliki transaksi peminjaman terkait.');
        }
    }
}
