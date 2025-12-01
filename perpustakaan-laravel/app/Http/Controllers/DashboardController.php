<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with statistics and charts (PRD 4.6).
     */
    public function index()
    {
        // Check user role
        $user = Auth::user();
        
        // Data untuk Mahasiswa
        if ($user->hasRole('Mahasiswa')) {
            // Statistik Mahasiswa
            $totalPeminjamanSaya = Peminjaman::where('user_id', $user->id)->count();
            $sedangDipinjam = Peminjaman::where('user_id', $user->id)
                ->where('status', 'DIPINJAM')
                ->count();
            $pending = Peminjaman::where('user_id', $user->id)
                ->where('status', 'PENDING')
                ->count();
            
            // Buku Terbaru (8 buku)
            $bukuTerbaru = Buku::with('kategori')
                ->where('stok', '>', 0)
                ->latest()
                ->limit(8)
                ->get();
            
            // Kategori untuk filter
            $kategoris = Kategori::withCount('bukus')->get();
            
            // Riwayat peminjaman terakhir (5 terakhir)
            $riwayatTerakhir = Peminjaman::with('buku')
                ->where('user_id', $user->id)
                ->latest()
                ->limit(5)
                ->get();
            
            return view('dashboard', compact(
                'totalPeminjamanSaya',
                'sedangDipinjam',
                'pending',
                'bukuTerbaru',
                'kategoris',
                'riwayatTerakhir'
            ));
        }
        
        // Data untuk Admin & Petugas (existing code)
        // 1. Statistik Dashboard (PRD 4.6)
        
        // Total Buku (judul)
        $totalBuku = Buku::count();
        
        // Total Stok Buku (semua stok)
        $totalStokBuku = Buku::sum('stok');
        
        // Total Anggota (role Mahasiswa)
        $totalAnggota = User::role('Mahasiswa')->count();
        
        // Transaksi Aktif (status DIPINJAM)
        $transaksiAktif = Peminjaman::where('status', 'DIPINJAM')->count();
        
        // Total Peminjaman Pending (menunggu approval)
        $totalPending = Peminjaman::where('status', 'PENDING')->count();
        
        // Total Peminjaman Selesai
        $totalSelesai = Peminjaman::where('status', 'DIKEMBALIKAN')->count();
        
        // Total Peminjaman Ditolak
        $totalDitolak = Peminjaman::where('status', 'DITOLAK')->count();
        
        // Total Peminjaman Keseluruhan
        $totalPeminjaman = Peminjaman::count();
        
        // Buku Terlaris (paling banyak dipinjam)
        $bukuTerlaris = Buku::withCount('peminjamen')
            ->orderBy('peminjamen_count', 'desc')
            ->limit(5)
            ->get();

        // 2. Aktivitas Login User Terakhir (PRD 4.6)
        // Query user, sort by last_login_at desc, limit 5
        $recentLogins = User::with('roles')
            ->whereNotNull('last_login_at')
            ->orderBy('last_login_at', 'desc')
            ->limit(5)
            ->get();

        // 3. Data Chart.js - Peminjaman per bulan (12 bulan terakhir) (PRD 4.6)
        $chartData = $this->getPeminjamanChartData();
        
        // 4. Data Chart - Status Peminjaman (Pie Chart)
        $statusChart = $this->getStatusChartData();
        
        // 5. Data Chart - Kategori Buku (Bar Chart)
        $kategoriChart = $this->getKategoriChartData();
        
        // 6. Data Chart - Peminjaman per Hari (7 hari terakhir)
        $weeklyChart = $this->getWeeklyChartData();

        // 7. Buku dengan stok rendah (optional - untuk alert)
        $bukuStokRendah = Buku::where('stok', '<=', 3)
            ->where('stok', '>', 0)
            ->orderBy('stok', 'asc')
            ->limit(5)
            ->get();
            
        // 8. Buku Habis
        $bukuHabis = Buku::where('stok', 0)->count();

        // 9. Peminjaman terbaru (optional - untuk monitoring)
        $peminjamanTerbaru = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->limit(5)
            ->get();

        // Kirim semua data ke view
        return view('dashboard', compact(
            'totalBuku',
            'totalStokBuku',
            'totalAnggota',
            'transaksiAktif',
            'totalPending',
            'totalSelesai',
            'totalDitolak',
            'totalPeminjaman',
            'bukuTerlaris',
            'bukuHabis',
            'recentLogins',
            'chartData',
            'statusChart',
            'kategoriChart',
            'weeklyChart',
            'bukuStokRendah',
            'peminjamanTerbaru'
        ));
    }

    /**
     * Get data peminjaman per bulan untuk Chart.js (12 bulan terakhir)
     * PRD 4.6: Chart peminjaman per bulan
     */
    private function getPeminjamanChartData()
    {
        // Ambil data 12 bulan terakhir
        $data = Peminjaman::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('YEAR(created_at) as tahun'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun', 'asc')
            ->orderBy('bulan', 'asc')
            ->get();

        // Format untuk Chart.js
        $labels = [];
        $values = [];

        foreach ($data as $item) {
            $monthName = date('M Y', mktime(0, 0, 0, $item->bulan, 1, $item->tahun));
            $labels[] = $monthName;
            $values[] = $item->total;
        }

        return [
            'labels' => $labels,
            'data' => $values,
        ];
    }
    
    /**
     * Get data status peminjaman untuk Pie Chart
     */
    private function getStatusChartData()
    {
        $pending = Peminjaman::where('status', 'PENDING')->count();
        $dipinjam = Peminjaman::where('status', 'DIPINJAM')->count();
        $dikembalikan = Peminjaman::where('status', 'DIKEMBALIKAN')->count();
        $ditolak = Peminjaman::where('status', 'DITOLAK')->count();
        
        return [
            'labels' => ['Pending', 'Dipinjam', 'Dikembalikan', 'Ditolak'],
            'data' => [$pending, $dipinjam, $dikembalikan, $ditolak],
            'colors' => ['#FFC107', '#2196F3', '#4CAF50', '#F44336']
        ];
    }
    
    /**
     * Get data kategori buku untuk Bar Chart
     */
    private function getKategoriChartData()
    {
        $kategoris = Kategori::withCount('bukus')
            ->orderBy('bukus_count', 'desc')
            ->limit(10)
            ->get();
        
        $labels = [];
        $values = [];
        
        foreach ($kategoris as $kategori) {
            $labels[] = $kategori->nama;
            $values[] = $kategori->bukus_count;
        }
        
        return [
            'labels' => $labels,
            'data' => $values
        ];
    }
    
    /**
     * Get data peminjaman 7 hari terakhir untuk Line Chart
     */
    private function getWeeklyChartData()
    {
        $data = Peminjaman::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();
        
        $labels = [];
        $values = [];
        
        // Generate 7 hari terakhir
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayName = now()->subDays($i)->format('D, d M');
            $labels[] = $dayName;
            
            $found = $data->firstWhere('tanggal', $date);
            $values[] = $found ? $found->total : 0;
        }
        
        return [
            'labels' => $labels,
            'data' => $values
        ];
    }
}
