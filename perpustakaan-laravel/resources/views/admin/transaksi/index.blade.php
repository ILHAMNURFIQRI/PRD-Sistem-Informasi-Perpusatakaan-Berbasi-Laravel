<x-app-layout>
    <!-- Main Content with proper spacing -->
    <div class="pt-16 lg:pl-64 min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Page Header -->
        <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
            <div class="px-4 sm:px-6 lg:px-8 py-4">
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    <i class="bi bi-arrow-left-right text-indigo-600"></i> {{ __('Manajemen Transaksi Peminjaman') }}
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
                        /* Dark mode overrides for Bootstrap components */
                        .dark .card { background-color: #1f2937; border-color: #374151; color: #e5e7eb; }
                        .dark .card-body { background-color: #1f2937; }
                        .dark .form-label { color: #e5e7eb; }
                        .dark .form-select { background-color: #111827; color: #e5e7eb; border-color: #374151; }
                        .dark .form-select:focus { background-color: #111827; color: #fff; border-color: #6366f1; box-shadow: none; }
                        .dark .alert-success { background-color: #064e3b; color: #bbf7d0; border-color: #047857; }
                        .dark .alert-danger { background-color: #7f1d1d; color: #fecaca; border-color: #b91c1c; }
                        .dark .table { color: #e5e7eb; }
                        .dark .table > :not(caption) > * > * { background-color: transparent; border-color: #374151; }
                    </style>

                    <div class="container-fluid">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="bi bi-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <h4 class="mb-4">
                            <i class="bi bi-list-ul text-primary"></i> Daftar Transaksi Peminjaman
                        </h4>

                        {{-- Filter Status --}}
                        <div class="card mb-3">
                            <div class="card-body">
                                <form method="GET" class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Filter by Status</label>
                                        <select name="status" class="form-select" onchange="this.form.submit()">
                                            <option value="">Semua Status</option>
                                            <option value="PENDING" {{ $status == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                                            <option value="DIPINJAM" {{ $status == 'DIPINJAM' ? 'selected' : '' }}>DIPINJAM</option>
                                            <option value="DIKEMBALIKAN" {{ $status == 'DIKEMBALIKAN' ? 'selected' : '' }}>DIKEMBALIKAN</option>
                                            <option value="DITOLAK" {{ $status == 'DITOLAK' ? 'selected' : '' }}>DITOLAK</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" class="text-white">
                                    <tr>
                                        <th class="text-center" width="3%">No</th>
                                        <th width="15%">Peminjam</th>
                                        <th width="20%">Buku</th>
                                        <th class="text-center" width="10%">Tgl Pinjam</th>
                                        <th class="text-center" width="10%">Tgl Wajib Kembali</th>
                                        <th class="text-center" width="10%">Tgl Kembali</th>
                                        <th class="text-center" width="10%">Status</th>
                                        <th class="text-center" width="12%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($peminjaman as $index => $item)
                                        <tr class="border-bottom">
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark">{{ $peminjaman->firstItem() + $index }}</span>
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
                                            <td class="text-center text-muted">{{ $item->tanggal_pinjam ? $item->tanggal_pinjam->format('d/m/Y') : '-' }}</td>
                                            <td class="text-center">
                                                @if($item->tanggal_wajib_kembali)
                                                    <span class="text-muted">{{ $item->tanggal_wajib_kembali->format('d/m/Y') }}</span>
                                                    @if($item->status == 'DIPINJAM' && $item->tanggal_wajib_kembali < now())
                                                        <br><small class="badge" style="background-color: #fee2e2; color: #b91c1c; border: 1px solid #b91c1c;">
                                                            <i class="bi bi-exclamation-circle"></i> Terlambat
                                                        </small>
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="text-center text-muted">{{ $item->tanggal_kembali ? $item->tanggal_kembali->format('d/m/Y') : '-' }}</td>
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
                                                <div class="btn-group-vertical btn-group-sm w-100 shadow-sm">
                                                    <a href="{{ route('admin.transaksi.show', $item->id) }}" class="btn btn-info btn-sm mb-1">
                                                        <i class="bi bi-eye"></i> Detail
                                                    </a>
                                                    @if($item->status == 'PENDING')
                                                        <button type="button" class="btn btn-success btn-sm mb-1 w-100" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#approveModal{{ $item->id }}">
                                                            <i class="bi bi-check"></i> Setujui
                                                        </button>
                                                        
                                                        <form action="{{ route('admin.transaksi.reject', $item->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-danger btn-sm w-100"
                                                                    onclick="return confirm('Yakin ingin menolak peminjaman ini?')">
                                                                <i class="bi bi-x"></i> Tolak
                                                            </button>
                                                        </form>
                                                    @elseif($item->status == 'DIPINJAM')
                                                        <form action="{{ route('admin.transaksi.return', $item->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-primary btn-sm w-100"
                                                                    onclick="return confirm('Konfirmasi bahwa buku telah dikembalikan?')">
                                                                <i class="bi bi-arrow-return-left"></i> Kembalikan
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        
                                        <!-- Modal Approve -->
                                        @if($item->status == 'PENDING')
                                        <div class="modal fade" id="approveModal{{ $item->id }}" tabindex="-1" aria-labelledby="approveModalLabel{{ $item->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.transaksi.approve', $item->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header bg-success text-white">
                                                            <h5 class="modal-title" id="approveModalLabel{{ $item->id }}">
                                                                <i class="bi bi-check-circle"></i> Setujui Peminjaman
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <strong>Peminjam:</strong> {{ $item->user->name }}<br>
                                                                <strong>Buku:</strong> {{ $item->buku->judul }}<br>
                                                                <strong>Stok Tersedia:</strong> {{ $item->buku->stok }}
                                                            </div>
                                                            <hr>
                                                            <div class="mb-3">
                                                                <label for="tanggal_wajib_kembali{{ $item->id }}" class="form-label">
                                                                    Tanggal Wajib Kembali <span class="text-danger">*</span>
                                                                </label>
                                                                <input type="date" 
                                                                       class="form-control @error('tanggal_wajib_kembali') is-invalid @enderror" 
                                                                       id="tanggal_wajib_kembali{{ $item->id }}" 
                                                                       name="tanggal_wajib_kembali" 
                                                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                                       value="{{ old('tanggal_wajib_kembali', date('Y-m-d', strtotime('+7 days'))) }}"
                                                                       required>
                                                                @error('tanggal_wajib_kembali')
                                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                                <small class="text-muted">Minimal besok ({{ date('d/m/Y', strtotime('+1 day')) }})</small>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                <i class="bi bi-x"></i> Batal
                                                            </button>
                                                            <button type="submit" class="btn btn-success">
                                                                <i class="bi bi-check-circle"></i> Setujui Peminjaman
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                                <p class="text-muted mt-2">Belum ada transaksi.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">{{ $peminjaman->links() }}</div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @if($errors->has('tanggal_wajib_kembali'))
    <script>
        // Auto-open modal if validation error
        document.addEventListener('DOMContentLoaded', function() {
            @foreach($peminjaman as $item)
                @if($item->status == 'PENDING')
                    var modal = new bootstrap.Modal(document.getElementById('approveModal{{ $item->id }}'));
                    modal.show();
                    @break
                @endif
            @endforeach
        });
    </script>
    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
