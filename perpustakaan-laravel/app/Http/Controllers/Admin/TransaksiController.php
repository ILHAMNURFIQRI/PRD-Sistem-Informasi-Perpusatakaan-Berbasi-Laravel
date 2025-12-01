<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Display a listing of all peminjaman.
     * Tampilkan semua peminjaman dengan filter by status
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);

        // Filter by status (default: PENDING)
        $status = $request->get('status', 'PENDING');
        if ($status && $status !== 'ALL') {
            $query->where('status', $status);
        }

        // Search by user name or book title
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->whereHas('user', function ($userQuery) use ($request) {
                    $userQuery->where('name', 'like', '%' . $request->search . '%');
                })
                ->orWhereHas('buku', function ($bukuQuery) use ($request) {
                    $bukuQuery->where('judul', 'like', '%' . $request->search . '%');
                });
            });
        }

        $peminjaman = $query->latest()->paginate(15);

        return view('admin.transaksi.index', compact('peminjaman', 'status'));
    }

    /**
     * Approve peminjaman.
     * Ubah status ke DIPINJAM dan kurangi stok buku (PRD 4.5)
     */
    public function approve(Request $request, Peminjaman $peminjaman)
    {
        try {
            // Log untuk debugging
            \Log::info('Approve request received', [
                'peminjaman_id' => $peminjaman->id,
                'current_status' => $peminjaman->status,
                'user' => auth()->user()->name,
                'user_role' => auth()->user()->getRoleNames(),
                'request_data' => $request->all()
            ]);

            // Validasi status harus PENDING
            if ($peminjaman->status !== 'PENDING') {
                \Log::warning('Attempt to approve non-pending peminjaman', [
                    'peminjaman_id' => $peminjaman->id,
                    'status' => $peminjaman->status
                ]);
                return back()->with('error', 'Hanya peminjaman dengan status PENDING yang dapat disetujui.');
            }

            // Validasi input tanggal wajib kembali
            $validated = $request->validate([
                'tanggal_wajib_kembali' => 'required|date|after:today',
            ], [
                'tanggal_wajib_kembali.required' => 'Tanggal wajib kembali wajib diisi.',
                'tanggal_wajib_kembali.date' => 'Format tanggal tidak valid.',
                'tanggal_wajib_kembali.after' => 'Tanggal wajib kembali harus setelah hari ini.',
            ]);

            DB::beginTransaction();

            try {
                $buku = $peminjaman->buku;

                // Cek stok buku
                if ($buku->stok <= 0) {
                    DB::rollBack();
                    \Log::error('Stock unavailable', [
                        'buku_id' => $buku->id,
                        'stok' => $buku->stok
                    ]);
                    return back()->with('error', 'Stok buku habis. Tidak dapat menyetujui peminjaman.');
                }

                // Update peminjaman
                $peminjaman->update([
                    'status' => 'DIPINJAM',
                    'tanggal_pinjam' => now()->toDateString(),
                    'tanggal_wajib_kembali' => $validated['tanggal_wajib_kembali'],
                ]);

                // Kurangi stok buku (PRD 4.5)
                $buku->decrement('stok');

                DB::commit();

                \Log::info('Peminjaman approved successfully', [
                    'peminjaman_id' => $peminjaman->id,
                    'new_stock' => $buku->fresh()->stok
                ]);

                return redirect()->route('admin.transaksi.index')
                    ->with('success', 'Peminjaman berhasil disetujui. Stok buku telah dikurangi.');

            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Database transaction failed', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                throw $e;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::warning('Validation failed', [
                'errors' => $e->errors()
            ]);
            return back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Validasi gagal. Silakan periksa input Anda.');
        } catch (\Exception $e) {
            \Log::error('Approve peminjaman failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()
                ->withInput()
                ->with('error', 'Gagal menyetujui peminjaman: ' . $e->getMessage());
        }
    }

    /**
     * Reject peminjaman.
     * Ubah status ke DITOLAK
     */
    public function reject(Peminjaman $peminjaman)
    {
        try {
            // Validasi status harus PENDING
            if ($peminjaman->status !== 'PENDING') {
                return back()->with('error', 'Hanya peminjaman dengan status PENDING yang dapat ditolak.');
            }

            $peminjaman->update([
                'status' => 'DITOLAK',
            ]);

            \Log::info('Peminjaman rejected', [
                'peminjaman_id' => $peminjaman->id,
                'user' => auth()->user()->name
            ]);

            return back()->with('success', 'Peminjaman berhasil ditolak.');
        } catch (\Exception $e) {
            \Log::error('Reject peminjaman failed', [
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Gagal menolak peminjaman: ' . $e->getMessage());
        }
    }

    /**
     * Mark peminjaman as returned.
     * Ubah status ke DIKEMBALIKAN dan tambah stok buku (PRD 4.5)
     */
    public function markAsReturned(Peminjaman $peminjaman)
    {
        try {
            // Validasi status harus DIPINJAM
            if ($peminjaman->status !== 'DIPINJAM') {
                return back()->with('error', 'Hanya peminjaman dengan status DIPINJAM yang dapat ditandai sebagai dikembalikan.');
            }

            DB::beginTransaction();

            try {
                $buku = $peminjaman->buku;

                // Update peminjaman
                $peminjaman->update([
                    'status' => 'DIKEMBALIKAN',
                    'tanggal_kembali' => now()->toDateString(),
                ]);

                // Tambah stok buku (PRD 4.5)
                $buku->increment('stok');

                DB::commit();

                \Log::info('Book returned successfully', [
                    'peminjaman_id' => $peminjaman->id,
                    'new_stock' => $buku->fresh()->stok
                ]);

                return back()->with('success', 'Buku berhasil ditandai sebagai dikembalikan. Stok buku telah ditambah.');
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            \Log::error('Return book failed', [
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Terjadi kesalahan saat memproses pengembalian: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified peminjaman.
     */
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['user', 'buku']);
        return view('admin.transaksi.show', compact('peminjaman'));
    }
}
