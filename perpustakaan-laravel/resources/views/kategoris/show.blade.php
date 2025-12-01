<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Bootstrap CSS CDN --}}
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

                    <div class="container">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Kategori</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%" class="bg-light">Nama Kategori</th>
                                        <td><strong>{{ $kategori->nama }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Deskripsi</th>
                                        <td>{{ $kategori->deskripsi ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Total Buku</th>
                                        <td>
                                            <span class="badge bg-info">{{ $kategori->bukus->count() }} buku</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Dibuat Pada</th>
                                        <td>{{ $kategori->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Terakhir Diupdate</th>
                                        <td>{{ $kategori->updated_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>

                                {{-- Daftar Buku dalam Kategori --}}
                                @if($kategori->bukus->count() > 0)
                                    <h6 class="mt-4 mb-3"><i class="bi bi-book"></i> Buku dalam Kategori Ini:</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Judul</th>
                                                    <th>Penulis</th>
                                                    <th>Stok</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($kategori->bukus as $index => $buku)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $buku->judul }}</td>
                                                        <td>{{ $buku->penulis }}</td>
                                                        <td>
                                                            @if($buku->stok > 10)
                                                                <span class="badge bg-success">{{ $buku->stok }}</span>
                                                            @elseif($buku->stok > 0)
                                                                <span class="badge bg-warning">{{ $buku->stok }}</span>
                                                            @else
                                                                <span class="badge bg-danger">Habis</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif

                                {{-- Action Buttons --}}
                                <div class="d-flex gap-2 mt-4">
                                    <a href="{{ route('kategoris.edit', $kategori->id) }}" class="btn btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="{{ route('kategoris.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Kembali
                                    </a>
                                    <form action="{{ route('kategoris.destroy', $kategori->id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bootstrap JS CDN --}}
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
