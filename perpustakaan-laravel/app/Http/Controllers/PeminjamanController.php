<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the user's peminjaman.
     * Tampilkan riwayat peminjaman hanya milik Auth::user()
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['buku', 'user'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Store a newly created peminjaman in storage.
     * Request Peminjaman - PRD 4.5
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
        ], [
            'buku_id.required' => 'Buku wajib dipilih.',
            'buku_id.exists' => 'Buku tidak ditemukan.',
        ]);

        $buku = Buku::findOrFail($validated['buku_id']);

        // Cek stok buku
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis. Tidak dapat meminjam.');
        }

        // PRD 4.5: Validasi - 1 anggota tidak bisa meminjam buku yang sama dua kali secara bersamaan
        $existingPeminjaman = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $validated['buku_id'])
            ->whereIn('status', ['PENDING', 'DIPINJAM'])
            ->first();

        if ($existingPeminjaman) {
            return back()->with('error', 'Anda sudah memiliki peminjaman buku ini yang sedang berjalan. Tidak dapat meminjam buku yang sama secara bersamaan.');
        }

        // Buat record peminjaman baru dengan status PENDING
        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $validated['buku_id'],
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'PENDING',
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil dibuat. Menunggu persetujuan petugas.');
    }

    /**
     * Display the specified peminjaman.
     */
    public function show(Peminjaman $peminjaman)
    {
        // Pastikan user hanya bisa melihat peminjaman miliknya sendiri
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $peminjaman->load(['buku', 'user']);
        return view('peminjaman.show', compact('peminjaman'));
    }
}
