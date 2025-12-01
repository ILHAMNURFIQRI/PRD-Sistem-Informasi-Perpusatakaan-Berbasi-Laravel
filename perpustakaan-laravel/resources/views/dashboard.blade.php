<x-app-layout>
    <!-- Main Content with proper spacing -->
    <div class="pt-16 lg:pl-64 min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Page Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                        <i class="bi bi-speedometer2 text-indigo-600"></i> {{ __('Dashboard') }}
                    </h2>
                    <div class="text-sm text-gray-500">
                        <i class="bi bi-clock"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="p-4">
            <div class="max-w-7xl mx-auto">
                <!-- Bootstrap & Icons -->
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

                {{-- Welcome Card --}}
                <style>
                    @keyframes floatY { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px);} }
                    @keyframes wiggle { 0%,100% { transform: rotate(-3deg);} 50% { transform: rotate(3deg);} }
                    @keyframes pulseGlow { 0%,100% { box-shadow: 0 0 0 0 rgba(255,255,255,0.25);} 50% { box-shadow: 0 0 0 10px rgba(255,255,255,0.08);} }
                    @keyframes orbit { from { transform: rotate(0deg) translateX(22px) rotate(0deg);} to { transform: rotate(360deg) translateX(22px) rotate(-360deg);} }
                    @keyframes gradientShift { 0%{background-position: 0% 50%;} 50%{background-position: 100% 50%;} 100%{background-position: 0% 50%;} }
                    .animated-gradient { background: linear-gradient(120deg, rgba(255,255,255,.08), rgba(255,255,255,.02)); background-size: 200% 200%; animation: gradientShift 8s ease infinite; }
                    .bg-grid {
                        background-image: linear-gradient(rgba(255,255,255,0.08) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.08) 1px, transparent 1px);
                        background-size: 24px 24px; background-position: -12px -12px;
                    }
                    .animate-floatY { animation: floatY 4s ease-in-out infinite; }
                    .animate-wiggle { animation: wiggle 3.6s ease-in-out infinite; }
                    .animate-pulseGlow { animation: pulseGlow 3s ease-in-out infinite; }
                    .animate-orbit { animation: orbit 8s linear infinite; transform-origin: center; }
                </style>

                <div class="relative overflow-hidden bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 rounded-2xl shadow-xl p-8 mb-6 text-white">
                    <div class="absolute inset-0 bg-grid opacity-20"></div>
                    <div class="absolute inset-0 animated-gradient"></div>
                    <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-3xl font-bold mb-2">
                        Selamat Datang, {{ Auth::user()->name }}! 👋
                    </h3>
                    <p class="text-indigo-100 mb-4">
                        @foreach(Auth::user()->roles as $role)
                            <span class="inline-block bg-white/20 backdrop-blur px-3 py-1 rounded-full text-sm font-medium">
                                <i class="bi bi-star-fill"></i> {{ $role->name }}
                            </span>
                        @endforeach
                    </p>
                    <p class="text-white/90">
                        Kelola sistem perpustakaan Anda dengan mudah dan efisien
                    </p>
                </div>
                <div class="hidden lg:block">
                    <div class="relative w-36 h-36">
                        <!-- glow ring -->
                        <div class="absolute inset-0 rounded-full bg-white/10 backdrop-blur animate-pulseGlow"></div>
                        <!-- orbiting dot -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="block w-3 h-3 bg-white/30 rounded-full animate-orbit"></span>
                        </div>
                        <!-- main icon -->
                        <div class="absolute inset-0 rounded-full flex items-center justify-center animate-floatY">
                            <i class="bi bi-book text-6xl drop-shadow-lg animate-wiggle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions removed (menu tersedia di sisi kiri) -->

        @role('Admin|Petugas')
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Total Buku -->
            <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow group transition-transform duration-300 hover:-translate-y-1 hover:shadow-2xl">
                <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-indigo-100 dark:bg-indigo-900/20 transition-colors duration-300 group-hover:bg-indigo-200 dark:group-hover:bg-indigo-900/40"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-600 text-white shadow-md transform transition-transform duration-300 group-hover:scale-105">
                            <i class="bi bi-book-fill text-xl"></i>
                        </span>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/30">Aktif</span>
                    </div>
                    <div class="mt-4 text-sm text-gray-500 dark:text-gray-300">Total Buku</div>
                    <div class="mt-1 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($totalBuku) }}</div>
                    <div class="mt-2 text-xs text-gray-500">Stok: {{ number_format($totalStokBuku) }} unit</div>
                    <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('bukus.index') }}" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline">Lihat Detail <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Total Anggota - Info -->
            <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow group transition-transform duration-300 hover:-translate-y-1 hover:shadow-2xl">
                <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-cyan-100 dark:bg-cyan-900/20 transition-colors duration-300 group-hover:bg-cyan-200 dark:group-hover:bg-cyan-900/40"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-cyan-600 text-white shadow-md transform transition-transform duration-300 group-hover:scale-105">
                            <i class="bi bi-people-fill text-xl"></i>
                        </span>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full text-cyan-700 dark:text-cyan-300 bg-cyan-50 dark:bg-cyan-900/30">Members</span>
                    </div>
                    <div class="mt-4 text-sm text-gray-500 dark:text-gray-300">Total Anggota</div>
                    <div class="mt-1 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($totalAnggota) }}</div>
                    <div class="mt-2 text-xs text-gray-500">Mahasiswa aktif</div>
                    <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('admin.anggota.index') }}" class="text-sm font-medium text-cyan-600 dark:text-cyan-400 hover:underline">Lihat Detail <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Sedang Dipinjam - Success -->
            <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow group transition-transform duration-300 hover:-translate-y-1 hover:shadow-2xl">
                <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-emerald-100 dark:bg-emerald-900/20 transition-colors duration-300 group-hover:bg-emerald-200 dark:group-hover:bg-emerald-900/40"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-600 text-white shadow-md transform transition-transform duration-300 group-hover:scale-105">
                            <i class="bi bi-arrow-repeat text-xl"></i>
                        </span>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-900/30">Live</span>
                    </div>
                    <div class="mt-4 text-sm text-gray-500 dark:text-gray-300">Sedang Dipinjam</div>
                    <div class="mt-1 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($transaksiAktif) }}</div>
                    <div class="mt-2 text-xs text-gray-500">Dari {{ number_format($totalPeminjaman) }} total</div>
                    <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('admin.transaksi.index', ['status' => 'DIPINJAM']) }}" class="text-sm font-medium text-emerald-600 dark:text-emerald-400 hover:underline">Lihat Detail <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Pending Approval - Warning -->
            <div class="relative overflow-hidden rounded-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow group transition-transform duration-300 hover:-translate-y-1 hover:shadow-2xl">
                <div class="absolute -right-10 -top-10 w-32 h-32 rounded-full bg-amber-100 dark:bg-amber-900/20 transition-colors duration-300 group-hover:bg-amber-200 dark:group-hover:bg-amber-900/40"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-amber-500 text-white shadow-md transform transition-transform duration-300 group-hover:scale-105">
                            <i class="bi bi-clock-history text-xl"></i>
                        </span>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-900/30">Pending</span>
                    </div>
                    <div class="mt-4 text-sm text-gray-500 dark:text-gray-300">Menunggu Approval</div>
                    <div class="mt-1 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($totalPending) }}</div>
                    <div class="mt-2 text-xs text-gray-500">Butuh perhatian</div>
                    <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('admin.transaksi.index', ['status' => 'PENDING']) }}" class="text-sm font-medium text-amber-600 dark:text-amber-400 hover:underline">Lihat Detail <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Additional Statistics Row --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Total Selesai -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Selesai</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalSelesai) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-check-circle-fill text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>
            
            <!-- Total Ditolak -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Ditolak</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalDitolak) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-x-circle-fill text-2xl text-red-600"></i>
                    </div>
                </div>
            </div>
            
            <!-- Buku Habis -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Buku Habis</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($bukuHabis) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-inbox-fill text-2xl text-orange-600"></i>
                    </div>
                </div>
            </div>
            
            <!-- Total Transaksi -->
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Total Transaksi</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($totalPeminjaman) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-graph-up text-2xl text-purple-600"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
            {{-- Chart Peminjaman Trend --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="text-lg font-bold text-gray-800">
                        <i class="bi bi-graph-up text-indigo-600"></i> Tren Peminjaman
                    </h5>
                    <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">12 Bulan Terakhir</span>
                </div>
                <canvas id="peminjamanChart" height="100"></canvas>
            </div>

            {{-- Chart Status Peminjaman (Pie Chart) --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="text-lg font-bold text-gray-800">
                        <i class="bi bi-pie-chart-fill text-purple-600"></i> Status Peminjaman
                    </h5>
                    <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">Saat Ini</span>
                </div>
                <canvas id="statusChart" height="100"></canvas>
            </div>
        </div>

        {{-- Additional Charts Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
            {{-- Top Kategori Buku --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="text-lg font-bold text-gray-800">
                        <i class="bi bi-bar-chart-fill text-green-600"></i> Top Kategori
                    </h5>
                    <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">Populer</span>
                </div>
                <canvas id="kategoriChart" height="140"></canvas>
            </div>
            
            {{-- Buku Terlaris --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-transparent dark:border-gray-700 p-6">
                <h5 class="text-lg font-bold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="bi bi-trophy-fill text-yellow-500"></i> Buku Terlaris
                </h5>
                <div class="space-y-3">
                    @forelse($bukuTerlaris as $index => $buku)
                        <div class="flex items-center space-x-3 p-2 bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 rounded-lg border border-gray-100 dark:border-gray-700">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm
                                {{ $index === 0 ? 'bg-yellow-100 text-yellow-700' : ($index === 1 ? 'bg-gray-100 text-gray-700' : ($index === 2 ? 'bg-orange-100 text-orange-700' : 'bg-blue-50 text-blue-600')) }}">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ Str::limit($buku->judul, 30) }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $buku->peminjamen_count }}x dipinjam</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">Belum ada data</p>
                    @endforelse
                </div>
            </div>

            {{-- Recent Logins --}}
            <div class="bg-white rounded-xl shadow-md p-6">
                <h5 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="bi bi-clock text-indigo-600"></i> Aktivitas Login
                </h5>
                <div class="space-y-3">
                    @forelse($recentLogins as $user)
                        <div class="flex items-center space-x-3 p-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-indigo-600 font-semibold text-sm">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->last_login_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <i class="bi bi-inbox text-4xl text-gray-300"></i>
                            <p class="text-gray-500 mt-2">Belum ada aktivitas</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Daily Activity Chart --}}
        <div class="bg-white rounded-xl shadow-md p-6 mb-4">
            <div class="flex items-center justify-between mb-4">
                <h5 class="text-lg font-bold text-gray-800">
                    <i class="bi bi-calendar3 text-blue-600"></i> Aktivitas 7 Hari Terakhir
                </h5>
                <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">Peminjaman Harian</span>
            </div>
            <canvas id="dailyChart" height="80"></canvas>
        </div>

        {{-- Buku Stok Rendah & Peminjaman Terbaru --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @if($bukuStokRendah->count() > 0)
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="text-lg font-bold text-gray-800">
                        <i class="bi bi-exclamation-triangle text-yellow-500"></i> Stok Rendah
                    </h5>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $bukuStokRendah->count() }} Items
                    </span>
                </div>
                <div class="space-y-3">
                    @foreach($bukuStokRendah as $buku)
                        <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-400">
                            <div class="flex-1">
                                <p class="font-medium text-gray-900 text-sm">{{ $buku->judul }}</p>
                                <p class="text-xs text-gray-500">{{ $buku->penulis }}</p>
                            </div>
                            <span class="bg-red-100 text-red-800 text-xs font-bold px-3 py-1 rounded-full">
                                {{ $buku->stok }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="bg-white rounded-xl shadow-md p-6">
                <h5 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="bi bi-list-ul text-indigo-600"></i> Peminjaman Terbaru
                </h5>
                <div class="space-y-3">
                    @forelse($peminjamanTerbaru->take(5) as $item)
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="bi bi-book text-blue-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $item->user->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $item->buku->judul }}</p>
                            </div>
                            <span class="badge 
                                @if($item->status == 'PENDING') bg-warning text-dark
                                @elseif($item->status == 'DIPINJAM') bg-info
                                @elseif($item->status == 'DIKEMBALIKAN') bg-success
                                @else bg-danger
                                @endif text-xs px-2 py-1 rounded">
                                {{ $item->status }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <i class="bi bi-inbox text-4xl text-gray-300"></i>
                            <p class="text-gray-500 mt-2">Belum ada transaksi</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        @endrole

        @role('Mahasiswa')
        {{-- Dashboard Mahasiswa dengan design card modern --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Stats Cards untuk Mahasiswa -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <i class="bi bi-journal-check text-5xl opacity-20"></i>
                    <div class="text-right">
                        <h3 class="text-4xl font-bold">{{ $totalPeminjamanSaya }}</h3>
                        <p class="text-blue-100 text-sm">Total Peminjaman</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <i class="bi bi-book-half text-5xl opacity-20"></i>
                    <div class="text-right">
                        <h3 class="text-4xl font-bold">{{ $sedangDipinjam }}</h3>
                        <p class="text-purple-100 text-sm">Sedang Dipinjam</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between mb-4">
                    <i class="bi bi-hourglass-split text-5xl opacity-20"></i>
                    <div class="text-right">
                        <h3 class="text-4xl font-bold">{{ $pending }}</h3>
                        <p class="text-orange-100 text-sm">Menunggu Persetujuan</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Katalog Buku Modern --}}
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
                <h5 class="text-xl font-bold text-gray-800">
                    <i class="bi bi-bookshelf text-indigo-600"></i> Katalog Buku Tersedia
                </h5>
                <a href="{{ route('katalog.index') }}" class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            {{-- Filter Kategori Modern --}}
            <div class="flex flex-wrap gap-2 mb-6">
                <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition text-sm font-medium">
                    Semua Kategori
                </a>
                @foreach($kategoris as $kategori)
                    <a href="{{ route('katalog.index', ['kategori_id' => $kategori->id]) }}" 
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">
                        {{ $kategori->nama }} 
                        <span class="ml-1 text-xs bg-white px-2 py-0.5 rounded-full">{{ $kategori->bukus_count }}</span>
                    </a>
                @endforeach
            </div>

            {{-- Grid Buku dengan Design Card Modern --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($bukuTerbaru as $buku)
                    <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100">
                        <div class="relative overflow-hidden h-56 rounded-t-xl">
                            <img src="{{ $buku->cover_url }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                 alt="{{ $buku->judul }}"
                                 onerror="this.src='{{ asset('images/default-cover.png') }}'">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </div>
                        
                        <div class="p-4">
                            <h6 class="font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-indigo-600 transition" title="{{ $buku->judul }}">
                                {{ $buku->judul }}
                            </h6>
                            <p class="text-sm text-gray-500 mb-3 flex items-center">
                                <i class="bi bi-person text-xs mr-1"></i> {{ Str::limit($buku->penulis, 20) }}
                            </p>
                            
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs bg-indigo-50 text-indigo-600 px-2 py-1 rounded-full font-medium">
                                    {{ $buku->kategori->nama ?? '-' }}
                                </span>
                                <span class="text-xs font-semibold {{ $buku->stok > 5 ? 'text-green-600 bg-green-50' : ($buku->stok > 0 ? 'text-yellow-600 bg-yellow-50' : 'text-red-600 bg-red-50') }} px-2 py-1 rounded-full">
                                    Stock: {{ $buku->stok }}
                                </span>
                            </div>
                            
                            {{-- Tombol Detail --}}
                            <a href="{{ route('katalog.show', $buku->id) }}" 
                               class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 rounded-lg transition-colors text-sm text-center">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-16">
                        <i class="bi bi-inbox text-6xl text-gray-300"></i>
                        <p class="text-gray-500 mt-4">Belum ada buku tersedia</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Riwayat Peminjaman --}}
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h5 class="text-xl font-bold text-gray-800">
                    <i class="bi bi-clock-history text-indigo-600"></i> Riwayat Terakhir
                </h5>
                <a href="{{ route('mahasiswa.peminjaman.index') }}" class="text-indigo-600 hover:text-indigo-700 font-medium text-sm">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if($riwayatTerakhir->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buku</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($riwayatTerakhir as $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                                                <i class="bi bi-book text-indigo-600"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $item->buku->judul }}</p>
                                                <p class="text-sm text-gray-500">{{ $item->buku->penulis }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-600">
                                        {{ $item->tanggal_pinjam ? $item->tanggal_pinjam->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-4">
                                        @if($item->status == 'PENDING')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                <i class="bi bi-clock"></i> PENDING
                                            </span>
                                        @elseif($item->status == 'DIPINJAM')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                <i class="bi bi-book"></i> DIPINJAM
                                            </span>
                                        @elseif($item->status == 'DIKEMBALIKAN')
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                <i class="bi bi-check-circle"></i> SELESAI
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                <i class="bi bi-x-circle"></i> DITOLAK
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4">
                                        <a href="{{ route('peminjaman.show', $item->id) }}" 
                                           class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-16">
                    <i class="bi bi-inbox text-6xl text-gray-300"></i>
                    <p class="text-gray-500 mt-4">Belum ada riwayat peminjaman</p>
                    <a href="{{ route('bukus.index') }}" class="mt-4 inline-block text-indigo-600 hover:text-indigo-700 font-medium">
                        Mulai Pinjam Buku <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @endif
        </div>
        @endrole
    </div>

    {{-- Chart.js Script --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @role('Admin|Petugas')
    <script>
        const chartData = @json($chartData);
        const statusChart = @json($statusChart);
        const kategoriChart = @json($kategoriChart);
        const weeklyChart = @json($weeklyChart);
        
        // 1. Line Chart - Tren Peminjaman (Primary Blue)
        const ctx1 = document.getElementById('peminjamanChart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: chartData.data,
                    borderColor: '#435EBE',
                    backgroundColor: 'rgba(67, 94, 190, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#435EBE',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(51, 51, 51, 0.9)',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return 'Peminjaman: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: '#6C757D'
                        },
                        grid: {
                            color: 'rgba(222, 226, 230, 0.5)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6C757D'
                        }
                    }
                }
            }
        });

        // 2. Doughnut Chart - Status Peminjaman
        const ctx2 = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: statusChart.labels,
                datasets: [{
                    data: statusChart.data,
                    backgroundColor: statusChart.colors,
                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            },
                            color: '#333333',
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(51, 51, 51, 0.9)',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const value = context.parsed;
                                const percentage = ((value / total) * 100).toFixed(1);
                                return context.label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });

        // 3. Bar Chart - Top Kategori
        const ctx3 = document.getElementById('kategoriChart').getContext('2d');
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: kategoriChart.labels,
                datasets: [{
                    label: 'Jumlah Buku',
                    data: kategoriChart.data,
                    backgroundColor: [
                        '#28C76F',  // Success - Hijau
                        '#435EBE',  // Primary - Biru
                        '#7367F0',  // Chart Purple
                        '#FF9F43',  // Warning - Oranye
                        '#E91E63',  // Chart Pink
                        '#00CFE8',  // Cyan
                        '#FFA1A1',  // Light Red
                        '#9C27B0',  // Deep Purple
                        '#FF6D00',  // Deep Orange
                        '#4CAF50'   // Material Green
                    ],
                    borderRadius: 8,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(51, 51, 51, 0.9)',
                        padding: 12,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6C757D',
                            font: {
                                size: 11
                            }
                        }
                    },
                    x: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: '#6C757D'
                        },
                        grid: {
                            color: 'rgba(222, 226, 230, 0.5)'
                        }
                    }
                }
            }
        });

        // 4. Line Chart - Aktivitas 7 Hari Terakhir
        const ctx4 = document.getElementById('dailyChart').getContext('2d');
        new Chart(ctx4, {
            type: 'line',
            data: {
                labels: weeklyChart.labels,
                datasets: [{
                    label: 'Peminjaman Harian',
                    data: weeklyChart.data,
                    borderColor: '#00CFE8',  // Chart Cyan
                    backgroundColor: 'rgba(0, 207, 232, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#00CFE8',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 12,
                                weight: 'bold'
                            },
                            color: '#333333',
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(51, 51, 51, 0.9)',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return 'Peminjaman: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: '#6C757D'
                        },
                        grid: {
                            color: 'rgba(222, 226, 230, 0.5)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6C757D',
                            font: {
                                size: 11
                            }
                        }
                    }
                }
            }
        });
    </script>
    @endrole

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
            </div>
        </main>
    </div>
</x-app-layout>
