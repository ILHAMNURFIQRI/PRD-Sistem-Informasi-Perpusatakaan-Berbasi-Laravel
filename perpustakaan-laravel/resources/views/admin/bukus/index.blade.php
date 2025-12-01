<x-app-layout>
    <!-- Main Content with proper spacing -->
    <div class="pt-16 lg:pl-64 min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Page Header -->
        <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
            <div class="px-4 sm:px-6 lg:px-8 py-4">
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    <i class="bi bi-book-fill text-indigo-600"></i> {{ __('Manajemen Buku') }}
                </h2>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4">
            <div class="max-w-7xl mx-auto">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-md sm:rounded-xl border border-transparent dark:border-gray-700">
                    <div class="p-6">
                    {{-- Bootstrap CSS CDN --}}
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
                    <style>
                        /* Dark mode overrides for Bootstrap elements */
                        .dark .card { background-color: #1f2937; border-color: #374151; color: #e5e7eb; }
                        .dark .card-body { background-color: #1f2937; }
                        .dark .form-label { color: #e5e7eb; }
                        .dark .form-control, .dark .form-select {
                            background-color: #111827; color: #e5e7eb; border-color: #374151;
                        }
                        .dark .form-control:focus, .dark .form-select:focus {
                            background-color: #111827; color: #fff; border-color: #6366f1; box-shadow: none;
                        }
                        .dark .btn-secondary { background-color: #374151; color: #e5e7eb; border-color: #4b5563; }
                        .dark .btn-secondary:hover { background-color: #4b5563; }
                        .dark .table { color: #e5e7eb; }
                        .dark .table > :not(caption) > * > * { background-color: transparent; border-color: #374151; }
                        .dark .alert-info { background-color: #1f2937; color: #93c5fd; border-color: #3b82f6; }
                    </style>

                    <div class="container-fluid">
                        {{-- Alert Messages --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Header with Add Button --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">
                                <i class="bi bi-book-fill text-primary"></i> Daftar Buku
                            </h4>
                            <a href="{{ route('bukus.create') }}" class="btn btn-primary shadow-sm">
                                <i class="bi bi-plus-circle"></i> Tambah Buku Baru
                            </a>
                        </div>

                        {{-- Search & Filter Form (PRD 4.2) --}}
                        <div class="card mb-4">
                            <div class="card-body">
                                <form action="{{ route('bukus.index') }}" method="GET" class="row g-3">
                                    <div class="col-md-5">
                                        <label for="search" class="form-label">Pencarian</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="search" 
                                               name="search" 
                                               value="{{ request('search') }}" 
                                               placeholder="Cari berdasarkan judul buku...">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="kategori_id" class="form-label">Filter Kategori</label>
                                        <select class="form-select" id="kategori_id" name="kategori_id">
                                            <option value="">-- Semua Kategori --</option>
                                            @foreach($kategoris as $kategori)
                                                <option value="{{ $kategori->id }}" 
                                                        {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                                    {{ $kategori->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary me-2">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                        <a href="{{ route('bukus.index') }}" class="btn btn-secondary">
                                            <i class="bi bi-arrow-clockwise"></i> Reset
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- Table --}}
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" class="text-white">
                                    <tr>
                                        <th class="text-center" width="5%">No</th>
                                        <th width="10%">Cover</th>
                                        <th width="20%">Judul</th>
                                        <th width="12%">ISBN</th>
                                        <th width="15%">Penulis</th>
                                        <th class="text-center" width="13%">Kategori</th>
                                        <th class="text-center" width="8%">Stok</th>
                                        <th class="text-center" width="17%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bukus as $index => $buku)
                                        <tr class="border-bottom">
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark">{{ $bukus->firstItem() + $index }}</span>
                                            </td>
                                            <td>
                                                @if($buku->cover)
                                                    <img src="{{ $buku->cover_url }}"
                                                         alt="Cover {{ $buku->judul }}"
                                                         class="rounded shadow-sm"
                                                         style="width: 60px; height: 80px; object-fit: cover;"
                                                         onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                    <div class="d-none align-items-center justify-content-center rounded shadow-sm"
                                                         style="width: 60px; height: 80px; background: linear-gradient(135deg, #435EBE 0%, #7367F0 100%);">
                                                        <i class="bi bi-book text-white" style="font-size: 1.5rem;"></i>
                                                    </div>
                                                @else
                                                    <div class="d-flex align-items-center justify-content-center rounded shadow-sm"
                                                         style="width: 60px; height: 80px; background: linear-gradient(135deg, #435EBE 0%, #7367F0 100%);">
                                                        <i class="bi bi-book text-white" style="font-size: 1.5rem;"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <strong class="text-dark">{{ $buku->judul }}</strong><br>
                                                <small class="text-muted">{{ $buku->penerbit }} ({{ $buku->tahun_terbit }})</small>
                                            </td>
                                            <td class="text-muted">{{ $buku->isbn }}</td>
                                            <td class="text-muted">{{ $buku->penulis }}</td>
                                            <td class="text-center">
                                                <span class="badge" style="background-color: #dbeafe; color: #1e40af; border: 1px solid #1e40af;">
                                                    <i class="bi bi-tag"></i> {{ $buku->kategori->nama ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                @if($buku->stok > 5)
                                                    <span class="badge" style="background-color: #d1fae5; color: #047857; border: 1px solid #047857;">
                                                        <i class="bi bi-check-circle"></i> {{ $buku->stok }}
                                                    </span>
                                                @elseif($buku->stok > 0)
                                                    <span class="badge" style="background-color: #fef3c7; color: #b45309; border: 1px solid #b45309;">
                                                        <i class="bi bi-exclamation-triangle"></i> {{ $buku->stok }}
                                                    </span>
                                                @else
                                                    <span class="badge" style="background-color: #fee2e2; color: #b91c1c; border: 1px solid #b91c1c;">
                                                        <i class="bi bi-x-circle"></i> {{ $buku->stok }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group shadow-sm" role="group">
                                                            <a href="{{ route('bukus.show', $buku->id) }}" 
                                                               class="btn btn-sm btn-info" 
                                                               title="Detail">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                            <a href="{{ route('bukus.edit', $buku->id) }}" 
                                                               class="btn btn-sm btn-warning" 
                                                               title="Edit">
                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                            <form action="{{ route('bukus.destroy', $buku->id) }}" 
                                                                  method="POST" 
                                                                  class="d-inline"
                                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" 
                                                                        class="btn btn-sm btn-danger" 
                                                                        title="Hapus">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                                <p class="text-muted mt-2">Tidak ada data buku.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                Menampilkan {{ $bukus->firstItem() ?? 0 }} - {{ $bukus->lastItem() ?? 0 }} 
                                dari {{ $bukus->total() }} data
                            </div>
                            <div>
                                {{ $bukus->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    {{-- Bootstrap JS & Icons --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</x-app-layout>
