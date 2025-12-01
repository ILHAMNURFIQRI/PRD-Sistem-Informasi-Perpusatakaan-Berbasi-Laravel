<x-app-layout>
    <!-- Main Content with proper spacing -->
    <div class="pt-16 lg:pl-64 min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Page Header -->
        <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
            <div class="px-4 sm:px-6 lg:px-8 py-4">
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    <i class="bi bi-file-earmark-bar-graph text-indigo-600"></i> {{ __('Laporan Peminjaman Buku') }}
                </h2>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4">
            <div class="max-w-7xl mx-auto">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-md sm:rounded-xl border border-transparent dark:border-gray-700">
                    <div class="p-6">
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
                        <style>
                            /* Dark mode overrides for Bootstrap filter + table */
                            .dark .card { background-color: #1f2937; border-color: #374151; color: #e5e7eb; }
                            .dark .card-body { background-color: #1f2937; }
                            .dark .form-label { color: #e5e7eb; }
                            .dark .form-control, .dark .form-select {
                                background-color: #111827;
                                color: #e5e7eb;
                                border-color: #374151;
                            }
                            .dark .form-control:focus, .dark .form-select:focus {
                                background-color: #111827;
                                color: #ffffff;
                                border-color: #6366f1;
                                box-shadow: none;
                            }
                            .dark .btn-secondary {
                                background-color: #374151;
                                color: #e5e7eb;
                                border-color: #4b5563;
                            }
                            .dark .btn-secondary:hover { background-color: #4b5563; }
                            .dark .table { color: #e5e7eb; }
                            .dark .table > :not(caption) > * > * {
                                background-color: transparent;
                                border-color: #374151;
                            }
                            .dark .text-muted { color: #9ca3af !important; }
                        </style>

                        <div class="container-fluid">
                            <h4 class="mb-4">
                                <i class="bi bi-filter text-primary"></i> Filter Laporan
                            </h4>

                            {{-- Filter Form --}}
                            <div class="card mb-4">
                                <div class="card-body">
                                    <form method="GET" class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">Tanggal Mulai</label>
                                            <input type="date" name="start_date" class="form-control" value="{{ $startDate ?? '' }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Tanggal Akhir</label>
                                            <input type="date" name="end_date" class="form-control" value="{{ $endDate ?? '' }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="">Semua Status</option>
                                                <option value="PENDING" {{ ($status ?? '') == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                                                <option value="DIPINJAM" {{ ($status ?? '') == 'DIPINJAM' ? 'selected' : '' }}>DIPINJAM</option>
                                                <option value="DIKEMBALIKAN" {{ ($status ?? '') == 'DIKEMBALIKAN' ? 'selected' : '' }}>DIKEMBALIKAN</option>
                                                <option value="DITOLAK" {{ ($status ?? '') == 'DITOLAK' ? 'selected' : '' }}>DITOLAK</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-end gap-2">
                                            <button type="submit" class="btn btn-primary flex-fill">
                                                <i class="bi bi-search"></i> Filter
                                            </button>
                                            <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">
                                                <i class="bi bi-arrow-clockwise"></i> Reset
                                            </a>
                                        </div>
                                    </form>

                                    {{-- Export Buttons --}}
                                    @if(isset($peminjaman) && $peminjaman->count() > 0)
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="d-flex gap-2">
                                                <form method="POST" action="{{ route('admin.laporan.exportPDF') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="tanggal_mulai" value="{{ $startDate ?? '' }}">
                                                    <input type="hidden" name="tanggal_selesai" value="{{ $endDate ?? '' }}">
                                                    <button type="submit" class="btn btn-danger" {{ !$startDate || !$endDate ? 'disabled' : '' }}>
                                                        <i class="bi bi-file-earmark-pdf"></i> Export PDF
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.laporan.exportExcelXlsx') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="tanggal_mulai" value="{{ $startDate ?? '' }}">
                                                    <input type="hidden" name="tanggal_selesai" value="{{ $endDate ?? '' }}">
                                                    <button type="submit" class="btn btn-success" {{ !$startDate || !$endDate ? 'disabled' : '' }}>
                                                        <i class="bi bi-file-earmark-spreadsheet"></i> Export Excel
                                                    </button>
                                                </form>
                                            </div>
                                            @if(!$startDate || !$endDate)
                                            <small class="text-muted mt-2 d-block">
                                                <i class="bi bi-info-circle"></i> Masukkan tanggal mulai dan akhir untuk mengaktifkan export
                                            </small>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <h4 class="mb-4">
                                <i class="bi bi-list-ul text-primary"></i> Data Laporan
                            </h4>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" class="text-white">
                                        <tr>
                                            <th class="text-center" width="5%">No</th>
                                            <th width="15%">Peminjam</th>
                                            <th width="20%">Buku</th>
                                            <th class="text-center" width="12%">Tgl Pinjam</th>
                                            <th class="text-center" width="12%">Tgl Kembali</th>
                                            <th class="text-center" width="10%">Durasi</th>
                                            <th class="text-center" width="12%">Status</th>
                                            <th class="text-center" width="12%">Denda</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($peminjaman ?? [] as $index => $item)
                                            <tr class="border-bottom">
                                                <td class="text-center">
                                                    <span class="badge bg-light text-dark">{{ $index + 1 }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="me-2" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                                            <i class="bi bi-person-fill text-white"></i>
                                                        </div>
                                                        <div>
                                                            <strong class="text-dark">{{ $item->user->name }}</strong><br>
                                                            <small class="text-muted">{{ $item->user->nim ?? '-' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <strong class="text-dark">{{ $item->buku->judul }}</strong><br>
                                                    <small class="text-muted">{{ $item->buku->penulis }}</small>
                                                </td>
                                                <td class="text-center text-muted">
                                                    @if($item->tanggal_pinjam)
                                                        {{ $item->tanggal_pinjam->format('d/m/Y') }}
                                                    @elseif($item->created_at)
                                                        <small class="text-warning">{{ $item->created_at->format('d/m/Y') }}<br>(Pengajuan)</small>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-center text-muted">{{ $item->tanggal_kembali ? $item->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                                                <td class="text-center text-muted">
                                                    @if($item->tanggal_pinjam && $item->tanggal_kembali)
                                                        {{ $item->tanggal_pinjam->diffInDays($item->tanggal_kembali) }} hari
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($item->status == 'PENDING')
                                                        <span class="badge" style="background-color: #fef3c7; color: #b45309; border: 1px solid #b45309;">
                                                            <i class="bi bi-clock"></i> PENDING
                                                        </span>
                                                    @elseif($item->status == 'DIPINJAM')
                                                        <span class="badge" style="background-color: #dbeafe; color: #1e40af; border: 1px solid #1e40af;">
                                                            <i class="bi bi-book"></i> DIPINJAM
                                                        </span>
                                                    @elseif($item->status == 'DIKEMBALIKAN')
                                                        <span class="badge" style="background-color: #d1fae5; color: #047857; border: 1px solid #047857;">
                                                            <i class="bi bi-check-circle"></i> DIKEMBALIKAN
                                                        </span>
                                                    @elseif($item->status == 'DITOLAK')
                                                        <span class="badge" style="background-color: #fee2e2; color: #b91c1c; border: 1px solid #b91c1c;">
                                                            <i class="bi bi-x-circle"></i> DITOLAK
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($item->denda > 0)
                                                        <span class="badge bg-danger">Rp {{ number_format($item->denda, 0, ',', '.') }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-4">
                                                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                                    <p class="text-muted mt-2">Tidak ada data laporan.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
