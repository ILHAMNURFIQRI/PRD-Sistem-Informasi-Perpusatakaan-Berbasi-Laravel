<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Buku Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-transparent dark:border-gray-700">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{-- Bootstrap CSS CDN --}}
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        /* Dark mode overrides to blend Bootstrap components */
                        .dark .card { background-color: #1f2937; border-color: #374151; color: #e5e7eb; }
                        .dark .card-body { background-color: #1f2937; }
                        .dark .form-label { color: #e5e7eb; }
                        .dark .form-text { color: #9ca3af !important; }
                        .dark .form-control, .dark .form-select { background-color: #111827; color: #e5e7eb; border-color: #374151; }
                        .dark .form-control::placeholder { color: #9ca3af; }
                        .dark .form-control:focus, .dark .form-select:focus { background-color: #111827; color: #fff; border-color: #6366f1; box-shadow: none; }
                        .dark .btn-secondary { background-color: #374151; color: #e5e7eb; border-color: #4b5563; }
                        .dark .btn-secondary:hover { background-color: #4b5563; }
                        .dark .alert-info { background-color: #1f2937; color: #93c5fd; border-color: #3b82f6; }
                    </style>

                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-md-10">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">Form Tambah Buku</h5>
                                    </div>
                                    <div class="card-body">
                                        {{-- Form dengan multipart untuk upload file --}}
                                        <form action="{{ route('bukus.store') }}" method="POST" enctype="multipart/form-data">
                                            @csrf

                                            {{-- Judul Buku --}}
                                            <div class="mb-3">
                                                <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                                                <input type="text" 
                                                       class="form-control @error('judul') is-invalid @enderror" 
                                                       id="judul" 
                                                       name="judul" 
                                                       value="{{ old('judul') }}" 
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
                                                       value="{{ old('isbn') }}" 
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
                                                       value="{{ old('penulis') }}" 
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
                                                       value="{{ old('penerbit') }}" 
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
                                                       value="{{ old('tahun_terbit') }}"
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
                                                          placeholder="Tulis deskripsi singkat tentang buku ini (opsional)">{{ old('deskripsi') }}</textarea>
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
                                                               value="{{ old('stok', 0) }}"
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
                                                                {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                                            {{ $kategori->nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('kategori_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Cover Buku (Upload File) --}}
                                            <div class="mb-3">
                                                <label for="cover" class="form-label">Cover Buku</label>
                                                <input type="file" 
                                                       class="form-control @error('cover') is-invalid @enderror" 
                                                       id="cover" 
                                                       name="cover" 
                                                       accept="image/jpeg,image/png,image/jpg,image/gif">
                                                <div class="form-text">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.</div>
                                                @error('cover')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- Preview Cover (Optional) --}}
                                            <div class="mb-3" id="coverPreview" style="display: none;">
                                                <label class="form-label">Preview Cover:</label>
                                                <div>
                                                    <img id="previewImage" src="#" alt="Preview" class="img-thumbnail" style="max-width: 200px;">
                                                </div>
                                            </div>

                                            {{-- Buttons --}}
                                            <div class="d-flex justify-content-between mt-4">
                                                <a href="{{ route('bukus.index') }}" class="btn btn-secondary">
                                                    <i class="bi bi-arrow-left"></i> Kembali
                                                </a>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-save"></i> Simpan Buku
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                {{-- Informasi Tambahan --}}
                                <div class="alert alert-info mt-3">
                                    <strong>Catatan:</strong>
                                    <ul class="mb-0">
                                        <li>Field bertanda <span class="text-danger">*</span> wajib diisi</li>
                                        <li>ISBN harus unik dan belum terdaftar</li>
                                        <li>Stok minimal 0 (nol)</li>
                                        <li>Cover buku bersifat opsional</li>
                                    </ul>
                                </div>

                                {{-- Daftar Cover Buku yang Pernah Diunggah --}}
                                @isset($covers)
                                <div class="mt-4">
                                    <h6>Cover Buku Sebelumnya:</h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        @forelse($covers as $cover)
                                            <img src="{{ $cover['url'] }}"
                                                 class="w-32 h-44 object-cover rounded-xl shadow-2xl"
                                                 alt="Book Cover"
                                                 onerror="this.style.display='none'">
                                        @empty
                                            <span class="text-muted">Belum ada cover yang diunggah.</span>
                                        @endforelse
                                    </div>
                                </div>
                                @endisset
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
