
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Transaksi Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

                    <div class="container">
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

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="bi bi-exclamation-triangle"></i> 
                                <strong>Error:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Status Badge --}}
                        <div class="text-center mb-4">
                            @if($peminjaman->status == 'PENDING')
                                <span class="badge bg-warning text-dark fs-5">STATUS: PENDING</span>
                            @elseif($peminjaman->status == 'DIPINJAM')
                                <span class="badge bg-info fs-5">STATUS: DIPINJAM</span>
                            @elseif($peminjaman->status == 'DIKEMBALIKAN')
                                <span class="badge bg-success fs-5">STATUS: DIKEMBALIKAN</span>
                            @elseif($peminjaman->status == 'DITOLAK')
                                <span class="badge bg-danger fs-5">STATUS: DITOLAK</span>
                            @endif
                        </div>

                        <div class="row">
                            {{-- Info Peminjam --}}
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><i class="bi bi-person"></i> Data Peminjam</h6>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <th width="40%">Nama</th>
                                                <td>: {{ $peminjaman->user->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Email</th>
                                                <td>: {{ $peminjaman->user->email }}</td>
                                            </tr>
                                            <tr>
                                                <th>NIM</th>
                                                <td>: {{ $peminjaman->user->nim ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Program Studi</th>
                                                <td>: {{ $peminjaman->user->program_studi ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Kontak</th>
                                                <td>: {{ $peminjaman->user->kontak ?? '-' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- Info Buku --}}
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0"><i class="bi bi-book"></i> Data Buku</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($peminjaman->buku->cover)
                                            <div class="text-center mb-3">
                                                <img src="{{ asset('storage/' . $peminjaman->buku->cover) }}" 
                                                     alt="Cover" 
                                                     class="img-thumbnail" 
                                                     style="max-width: 150px; max-height: 200px; object-fit: cover;">
                                            </div>
                                        @endif
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <th width="40%">Judul</th>
                                                <td>: {{ $peminjaman->buku->judul }}</td>
                                            </tr>
                                            <tr>
                                                <th>ISBN</th>
                                                <td>: {{ $peminjaman->buku->isbn }}</td>
                                            </tr>
                                            <tr>
                                                <th>Penulis</th>
                                                <td>: {{ $peminjaman->buku->penulis }}</td>
                                            </tr>
                                            <tr>
                                                <th>Penerbit</th>
                                                <td>: {{ $peminjaman->buku->penerbit }}</td>
                                            </tr>
                                            <tr>
                                                <th>Stok Saat Ini</th>
                                                <td>: <span class="badge bg-info">{{ $peminjaman->buku->stok }}</span></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Info Transaksi --}}
                        <div class="card mb-3">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0"><i class="bi bi-calendar-event"></i> Detail Transaksi</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%">Tanggal Pengajuan</th>
                                        <td>{{ $peminjaman->tanggal_pinjam ? $peminjaman->tanggal_pinjam->format('d/m/Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Wajib Kembali</th>
                                        <td>
                                            {{ $peminjaman->tanggal_wajib_kembali ? $peminjaman->tanggal_wajib_kembali->format('d/m/Y') : 'Belum disetujui' }}
                                            @if($peminjaman->status == 'DIPINJAM' && $peminjaman->tanggal_wajib_kembali < now())
                                                <span class="badge bg-danger ms-2">Terlambat {{ $peminjaman->tanggal_wajib_kembali->diffInDays(now()) }} hari</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Kembali</th>
                                        <td>{{ $peminjaman->tanggal_kembali ? $peminjaman->tanggal_kembali->format('d/m/Y') : 'Belum dikembalikan' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            @if($peminjaman->status == 'PENDING')
                                                <span class="badge bg-warning text-dark">PENDING</span>
                                            @elseif($peminjaman->status == 'DIPINJAM')
                                                <span class="badge bg-info">DIPINJAM</span>
                                            @elseif($peminjaman->status == 'DIKEMBALIKAN')
                                                <span class="badge bg-success">DIKEMBALIKAN</span>
                                            @elseif($peminjaman->status == 'DITOLAK')
                                                <span class="badge bg-danger">DITOLAK</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        {{-- Form Approve dengan Input Tanggal --}}
                        @if($peminjaman->status == 'PENDING')
                            <div class="card mb-3 border-success">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="bi bi-check-circle"></i> Aksi Peminjaman</h6>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> 
                                        <strong>Informasi:</strong> Klik tombol di bawah untuk menyetujui atau menolak peminjaman ini.
                                    </div>

                                    <button type="button" class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#approveModal">
                                        <i class="bi bi-check-circle"></i> Setujui Peminjaman
                                    </button>
                                    
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                        <i class="bi bi-x-circle"></i> Tolak Peminjaman
                                    </button>
                                </div>
                            </div>

                            {{-- Modal Approve --}}
                            <div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.transaksi.approve', $peminjaman->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-success text-white">
                                                <h5 class="modal-title" id="approveModalLabel">
                                                    <i class="bi bi-check-circle"></i> Setujui Peminjaman
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="tanggal_wajib_kembali" class="form-label">
                                                        <i class="bi bi-calendar-event"></i> Tanggal Wajib Kembali <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="date" 
                                                           class="form-control @error('tanggal_wajib_kembali') is-invalid @enderror" 
                                                           id="tanggal_wajib_kembali" 
                                                           name="tanggal_wajib_kembali" 
                                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                           value="{{ date('Y-m-d', strtotime('+7 days')) }}"
                                                           required>
                                                    @error('tanggal_wajib_kembali')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="text-muted">
                                                        <i class="bi bi-info-circle"></i> Tentukan tanggal kapan buku harus dikembalikan (minimal besok)
                                                    </small>
                                                </div>
                                                
                                                <div class="alert alert-info mb-0">
                                                    <i class="bi bi-info-circle"></i> 
                                                    <strong>Perhatian:</strong> Dengan menyetujui peminjaman ini, stok buku akan berkurang 1 unit.
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="bi bi-x"></i> Batal
                                                </button>
                                                <button type="submit" class="btn btn-success">
                                                    <i class="bi bi-check-circle"></i> Ya, Setujui
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Modal Reject --}}
                            <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.transaksi.reject', $peminjaman->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="rejectModalLabel">
                                                    <i class="bi bi-x-circle"></i> Tolak Peminjaman
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-warning">
                                                    <i class="bi bi-exclamation-triangle"></i> 
                                                    <strong>Perhatian:</strong> Peminjaman ini akan ditolak dan tidak dapat diubah lagi.
                                                </div>
                                                <p>Apakah Anda yakin ingin menolak peminjaman buku <strong>{{ $peminjaman->buku->judul }}</strong> oleh <strong>{{ $peminjaman->user->name }}</strong>?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="bi bi-x"></i> Batal
                                                </button>
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="bi bi-x-circle"></i> Ya, Tolak
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Form Return jika sudah DIPINJAM --}}
                        @if($peminjaman->status == 'DIPINJAM')
                            <div class="card mb-3 border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="bi bi-arrow-return-left"></i> Tandai Buku Sudah Dikembalikan</h6>
                                </div>
                                <div class="card-body">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#returnModal">
                                        <i class="bi bi-arrow-return-left"></i> Tandai Sudah Dikembalikan
                                    </button>
                                </div>
                            </div>

                            {{-- Modal Return --}}
                            <div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.transaksi.return', $peminjaman->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title" id="returnModalLabel">
                                                    <i class="bi bi-arrow-return-left"></i> Konfirmasi Pengembalian Buku
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-info">
                                                    <i class="bi bi-info-circle"></i> 
                                                    <strong>Informasi:</strong> Dengan menandai sebagai dikembalikan, stok buku akan bertambah 1 unit.
                                                </div>
                                                <p>Apakah buku <strong>{{ $peminjaman->buku->judul }}</strong> sudah benar-benar dikembalikan oleh <strong>{{ $peminjaman->user->name }}</strong>?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="bi bi-x"></i> Batal
                                                </button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-arrow-return-left"></i> Ya, Sudah Dikembalikan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Back Button --}}
                        <div class="text-center">
                            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Transaksi
                            </a>
                        </div>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
