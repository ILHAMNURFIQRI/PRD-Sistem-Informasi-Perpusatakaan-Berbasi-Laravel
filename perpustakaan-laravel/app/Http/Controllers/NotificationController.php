<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function getNotifications()
    {
        $user = Auth::user();
        $notifications = [];
        $unreadCount = 0;

        // Untuk Mahasiswa - cek peminjaman sendiri
        if ($user->hasRole('Mahasiswa')) {
            // Peminjaman yang akan jatuh tempo dalam 3 hari
            $upcomingDue = Peminjaman::where('user_id', $user->id)
                ->where('status', 'dipinjam')
                ->whereBetween('tanggal_kembali', [
                    Carbon::now(),
                    Carbon::now()->addDays(3)
                ])
                ->with('buku')
                ->get();

            foreach ($upcomingDue as $peminjaman) {
                $daysLeft = Carbon::now()->diffInDays($peminjaman->tanggal_kembali, false);
                $notifications[] = [
                    'type' => 'warning',
                    'icon' => 'clock',
                    'title' => 'Segera Jatuh Tempo',
                    'message' => "Buku \"{$peminjaman->buku->judul}\" akan jatuh tempo dalam " . ceil($daysLeft) . " hari",
                    'time' => $peminjaman->tanggal_kembali->diffForHumans(),
                    'link' => route('mahasiswa.peminjaman.index')
                ];
                $unreadCount++;
            }

            // Peminjaman yang sudah terlambat
            $overdue = Peminjaman::where('user_id', $user->id)
                ->where('status', 'dipinjam')
                ->where('tanggal_kembali', '<', Carbon::now())
                ->with('buku')
                ->get();

            foreach ($overdue as $peminjaman) {
                $daysOverdue = Carbon::now()->diffInDays($peminjaman->tanggal_kembali);
                $notifications[] = [
                    'type' => 'danger',
                    'icon' => 'exclamation',
                    'title' => 'Terlambat!',
                    'message' => "Buku \"{$peminjaman->buku->judul}\" terlambat {$daysOverdue} hari. Segera kembalikan!",
                    'time' => $peminjaman->tanggal_kembali->diffForHumans(),
                    'link' => route('mahasiswa.peminjaman.index')
                ];
                $unreadCount++;
            }
        }

        // Untuk Admin & Petugas
        if ($user->hasRole(['Admin', 'Petugas'])) {
            // Semua peminjaman yang terlambat
            $allOverdue = Peminjaman::where('status', 'dipinjam')
                ->where('tanggal_kembali', '<', Carbon::now())
                ->with(['buku', 'user'])
                ->get();

            foreach ($allOverdue as $peminjaman) {
                $daysOverdue = Carbon::now()->diffInDays($peminjaman->tanggal_kembali);
                $notifications[] = [
                    'type' => 'danger',
                    'icon' => 'exclamation',
                    'title' => 'Peminjaman Terlambat',
                    'message' => "{$peminjaman->user->name} terlambat mengembalikan \"{$peminjaman->buku->judul}\" ({$daysOverdue} hari)",
                    'time' => $peminjaman->tanggal_kembali->diffForHumans(),
                    'link' => route('admin.peminjaman.index')
                ];
                $unreadCount++;
            }

            // Buku dengan stok rendah (stok <= 2)
            $lowStock = Buku::where('stok', '<=', 2)
                ->where('stok', '>', 0)
                ->get();

            foreach ($lowStock as $buku) {
                $notifications[] = [
                    'type' => 'warning',
                    'icon' => 'alert',
                    'title' => 'Stok Buku Rendah',
                    'message' => "Buku \"{$buku->judul}\" hanya tersisa {$buku->stok} eksemplar",
                    'time' => 'Sekarang',
                    'link' => route('admin.buku.index')
                ];
                $unreadCount++;
            }

            // Buku habis (stok = 0)
            $outOfStock = Buku::where('stok', 0)->get();

            foreach ($outOfStock as $buku) {
                $notifications[] = [
                    'type' => 'danger',
                    'icon' => 'x-circle',
                    'title' => 'Stok Habis',
                    'message' => "Buku \"{$buku->judul}\" sudah habis",
                    'time' => 'Sekarang',
                    'link' => route('admin.buku.index')
                ];
                $unreadCount++;
            }

            // Peminjaman baru hari ini
            $newLoans = Peminjaman::whereDate('tanggal_pinjam', Carbon::today())
                ->with(['buku', 'user'])
                ->get();

            foreach ($newLoans as $peminjaman) {
                $notifications[] = [
                    'type' => 'success',
                    'icon' => 'check',
                    'title' => 'Peminjaman Baru',
                    'message' => "{$peminjaman->user->name} meminjam \"{$peminjaman->buku->judul}\"",
                    'time' => $peminjaman->created_at->diffForHumans(),
                    'link' => route('admin.peminjaman.index')
                ];
            }
        }

        // Limit notifikasi maksimal 10
        $notifications = array_slice($notifications, 0, 10);

        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => min($unreadCount, 9), // Max 9+ display
            'hasMore' => $unreadCount > 10
        ]);
    }
}
