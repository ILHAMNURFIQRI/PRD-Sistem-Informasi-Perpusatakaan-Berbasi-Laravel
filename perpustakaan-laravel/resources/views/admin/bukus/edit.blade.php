<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Buku') }}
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
                                    <div class="card-header bg-warning text-dark">
                                        <h5 class="mb-0">Form Edit Buku</h5>
                                    </div>
                                    <div class="card-body">
                                        {{-- Form dengan multipart untuk upload file --}}
                                        <form action="{{ route('bukus.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')

                                            {{-- Judul Buku --}}
                                            <div class="mb-3">
                                                <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                                                <input type="text" 
                                                       class="form-control @error('judul') is-invalid @enderror" 
                                                       id="judul" 
                                                       name="judul" 
                                                       value="{{ old('judul', $buku->judul) }}" 
                                                       placeholder="Masukkan judul buku">
                                                @error('judul')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- ISBN --}}
                                            <div class="mb-3">
                                                <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
                                                <input type="text" 
                                                       class="form-control @error('isbn') is-invalid @enderror" 
                                                       id="isbn" 
                                                       name="isbn" 
                                                       value="{{ old('isbn', $buku->isbn) }}" 
                                                       placeholder="Masukkan ISBN buku">
                                                @error('isbn')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Penulis --}}
                                            <div class="mb-3">
                                                <label for="penulis" class="form-label">Penulis <span class="text-danger">*</span></label>
                                                <input type="text" 
                                                       class="form-control @error('penulis') is-invalid @enderror" 
                                                       id="penulis" 
                                                       name="penulis" 
                                                       value="{{ old('penulis', $buku->penulis) }}" 
                                                       placeholder="Masukkan nama penulis">
                                                @error('penulis')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Penerbit --}}
                                            <div class="mb-3">
                                                <label for="penerbit" class="form-label">Penerbit <span class="text-danger">*</span></label>
                                                <input type="text" 
                                                       class="form-control @error('penerbit') is-invalid @enderror" 
                                                       id="penerbit" 
                                                       name="penerbit" 
                                                       value="{{ old('penerbit', $buku->penerbit) }}" 
                                                       placeholder="Masukkan nama penerbit">
                                                @error('penerbit')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Tahun Terbit --}}
                                            <div class="mb-3">
                                                <label for="tahun_terbit" class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                                                <input type="number"
                                                       class="form-control @error('tahun_terbit') is-invalid @enderror"
                                                       id="tahun_terbit"
                                                       name="tahun_terbit"
                                                       value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                                                       min="1900"
                                                       max="{{ date('Y') + 1 }}"
                                                       placeholder="Contoh: {{ date('Y') }}">
                                                @error('tahun_terbit')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Deskripsi --}}
                                            <div class="mb-3">
                                                <label for="deskripsi" class="form-label">Deskripsi Buku</label>
                                                <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                                          id="deskripsi"
                                                          name="deskripsi"
                                                          rows="4"
                                                          placeholder="Tulis deskripsi singkat tentang buku ini (opsional)">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                                                @error('deskripsi')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Row untuk Stok --}}
                                            <div class="row">
                                                <div class="col-md-6">
                                                    {{-- Stok --}}
                                                    <div class="mb-3">
                                                        <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                                                        <input type="number"
                                                               class="form-control @error('stok') is-invalid @enderror"
                                                               id="stok"
                                                               name="stok"
                                                               value="{{ old('stok', $buku->stok) }}"
                                                               min="0"
                                                               placeholder="Jumlah stok buku">
                                                        @error('stok')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Kategori (Dropdown) --}}
                                            <div class="mb-3">
                                                <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                                                <select class="form-select @error('kategori_id') is-invalid @enderror" 
                                                        id="kategori_id" 
                                                        name="kategori_id">
                                                    <option value="">-- Pilih Kategori --</option>
                                                    @foreach($kategoris as $kategori)
                                                        <option value="{{ $kategori->id }}" 
                                                                {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                                            {{ $kategori->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('kategori_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Cover Saat Ini --}}
                                            @if($buku->cover)
                                                <div class="mb-3">
                                                    <label class="form-label">Cover Saat Ini:</label>
                                                    <div>
                                                        <img src="{{ $buku->cover_url }}"
                                                             alt="Current Cover"
                                                             class="img-thumbnail"
                                                             style="max-width: 200px;">
                                                    </div>
                                                </div>
                                            @endif

                                            {{-- Cover Buku Baru (Upload File) --}}
                                            <div class="mb-3">
                                                <label for="cover" class="form-label">Ganti Cover Buku</label>
                                                <input type="file" 
                                                       class="form-control @error('cover') is-invalid @enderror" 
                                                       id="cover" 
                                                       name="cover" 
                                                       accept="image/jpeg,image/png,image/jpg,image/gif">
                                                <div class="form-text">Kosongkan jika tidak ingin mengganti cover. Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.</div>
                                                @error('cover')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Preview Cover Baru (Optional) --}}
                                            <div class="mb-3" id="coverPreview" style="display: none;">
                                                <label class="form-label">Preview Cover Baru:</label>
                                                <div>
                                                    <img id="previewImage" src="#" alt="Preview" class="img-thumbnail" style="max-width: 200px;">
                                                </div>
                                            </div>

                                            {{-- Buttons --}}
                                            <div class="d-flex justify-content-between mt-4">
                                                <a href="{{ route('bukus.index') }}" class="btn btn-secondary">
                                                    <i class="bi bi-arrow-left"></i> Kembali
                                                </a>
                                                <button type="submit" class="btn btn-warning">
                                                    <i class="bi bi-save"></i> Update Buku
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                {{-- Informasi Tambahan --}}
                                <div class="alert alert-warning mt-3">
                                    <strong>Catatan:</strong>
                                    <ul class="mb-0">
                                        <li>Field bertanda <span class="text-danger">*</span> wajib diisi</li>
                                        <li>ISBN harus unik dan belum terdaftar</li>
                                        <li>Cover lama akan diganti jika Anda upload cover baru</li>
                                        <li>Kosongkan field cover jika tidak ingin mengganti</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- JavaScript untuk Preview Image --}}
                    <script>
                        document.getElementById('cover').addEventListener('change', function(e) {
                            const file = e.target.files[0];
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(event) {
                                    document.getElementById('previewImage').src = event.target.result;
                                    document.getElementById('coverPreview').style.display = 'block';
                                };
                                reader.readAsDataURL(file);
                            } else {
                                document.getElementById('coverPreview').style.display = 'none';
                            }
                        });
                    </script>

                    {{-- Bootstrap Icons CDN --}}
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
