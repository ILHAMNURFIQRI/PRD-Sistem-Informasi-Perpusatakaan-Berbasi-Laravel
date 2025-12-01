<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Bootstrap CSS CDN --}}
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-md-10">
                                <div class="card">
                                    <div class="card-header bg-info text-white">
                                        <h5 class="mb-0">Informasi Detail Buku</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            {{-- Cover Buku --}}
                                            <div class="col-md-3 text-center mb-4">
                                                @if($buku->cover)
                                                    <img src="{{ $buku->cover_url }}"
                                                         alt="Cover {{ $buku->judul }}"
                                                         class="img-fluid rounded shadow"
                                                         style="max-height: 400px; object-fit: cover;">
                                                @else
                                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                                                         style="height: 300px;">
                                                        <div class="text-center">
                                                            <i class="bi bi-book" style="font-size: 4rem;"></i>
                                                            <p class="mt-2">Tidak Ada Cover</p>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Detail Informasi --}}
                                            <div class="col-md-9">
                                                <table class="table table-bordered">
                                                    <tbody>
                                                        <tr>
                                                            <th width="30%" class="bg-light">Judul Buku</th>
                                                            <td><strong>{{ $buku->judul }}</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <th class="bg-light">ISBN</th>
                                                            <td>{{ $buku->isbn }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="bg-light">Penulis</th>
                                                            <td>{{ $buku->penulis }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="bg-light">Penerbit</th>
                                                            <td>{{ $buku->penerbit }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="bg-light">Tahun Terbit</th>
                                                            <td>{{ $buku->tahun_terbit }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="bg-light">Deskripsi</th>
                                                            <td>{{ $buku->deskripsi ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="bg-light">Kategori</th>
                                                            <td>
                                                                <span class="badge bg-info fs-6">{{ $buku->kategori->nama ?? '-' }}</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th class="bg-light">Stok</th>
                                                            <td>
                                                                @if($buku->stok > 5)
                                                                    <span class="badge bg-success fs-6">{{ $buku->stok }} tersedia</span>
                                                                @elseif($buku->stok > 0)
                                                                    <span class="badge bg-warning fs-6">{{ $buku->stok }} tersedia (stok terbatas)</span>
                                                                @else
                                                                    <span class="badge bg-danger fs-6">Stok habis</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th class="bg-light">Ditambahkan Pada</th>
                                                            <td>{{ $buku->created_at->format('d/m/Y H:i') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="bg-light">Terakhir Diupdate</th>
                                                            <td>{{ $buku->updated_at->format('d/m/Y H:i') }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                {{-- Action Buttons --}}
                                                <div class="d-flex justify-content-between mt-4">
                                                    <a href="{{ route('bukus.index') }}" class="btn btn-secondary">
                                                        <i class="bi bi-arrow-left"></i> Kembali
                                                    </a>
                                                    <div>
                                                        <a href="{{ route('bukus.edit', $buku->id) }}" class="btn btn-warning">
                                                            <i class="bi bi-pencil"></i> Edit Buku
                                                        </a>
                                                        <form action="{{ route('bukus.destroy', $buku->id) }}" 
                                                              method="POST" 
                                                              class="d-inline"
                                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="bi bi-trash"></i> Hapus Buku
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Statistik Peminjaman (Optional) --}}
                                <div class="card mt-4">
                                    <div class="card-header bg-secondary text-white">
                                        <h6 class="mb-0">Statistik Peminjaman</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-md-4">
                                                <div class="border rounded p-3">
                                                    <i class="bi bi-clock-history text-primary" style="font-size: 2rem;"></i>
                                                    <h4 class="mt-2">{{ $buku->peminjamen->where('status', 'PENDING')->count() }}</h4>
                                                    <p class="text-muted mb-0">Pending</p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="border rounded p-3">
                                                    <i class="bi bi-book text-info" style="font-size: 2rem;"></i>
                                                    <h4 class="mt-2">{{ $buku->peminjamen->where('status', 'DIPINJAM')->count() }}</h4>
                                                    <p class="text-muted mb-0">Sedang Dipinjam</p>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="border rounded p-3">
                                                    <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                                                    <h4 class="mt-2">{{ $buku->peminjamen->where('status', 'DIKEMBALIKAN')->count() }}</h4>
                                                    <p class="text-muted mb-0">Total Peminjaman</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bootstrap Icons CDN --}}
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
