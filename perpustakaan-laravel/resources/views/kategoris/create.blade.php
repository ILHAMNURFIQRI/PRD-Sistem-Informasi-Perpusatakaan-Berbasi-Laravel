<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Tambah Kategori Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    {{-- Bootstrap CSS CDN --}}
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
                    <style>
                        /* Dark mode overrides for Bootstrap elements inside Tailwind's .dark */
                        .dark .card {
                            background-color: #1f2937; /* gray-800 */
                            border-color: #374151; /* gray-700 */
                            color: #e5e7eb; /* gray-200 */
                        }
                        .dark .card-body { background-color: #1f2937; }
                        .dark .form-label { color: #e5e7eb; }
                        .dark .form-text { color: #9ca3af !important; }
                        .dark .form-control {
                            background-color: #111827; /* gray-900 */
                            color: #e5e7eb;
                            border-color: #374151;
                        }
                        .dark .form-control::placeholder { color: #9ca3af; }
                        .dark .form-control:focus {
                            background-color: #111827;
                            color: #ffffff;
                            border-color: #6366f1; /* indigo-500 */
                            box-shadow: none;
                        }
                        .dark .btn-secondary {
                            background-color: #374151;
                            color: #e5e7eb;
                            border-color: #4b5563;
                        }
                        .dark .btn-secondary:hover { background-color: #4b5563; }
                        .dark .invalid-feedback { color: #fca5a5; }
                    </style>

                    <div class="container">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="bi bi-folder-plus"></i> Form Tambah Kategori</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('kategoris.store') }}" method="POST">
                                    @csrf

                                    {{-- Nama Kategori --}}
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">
                                            Nama Kategori <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('nama') is-invalid @enderror" 
                                               id="nama" 
                                               name="nama" 
                                               value="{{ old('nama') }}" 
                                               placeholder="Contoh: Fiksi, Non-Fiksi, Teknologi"
                                               required>
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Nama kategori harus unik.</small>
                                    </div>

                                    {{-- Deskripsi --}}
                                    <div class="mb-3">
                                        <label for="deskripsi" class="form-label">Deskripsi</label>
                                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                                  id="deskripsi" 
                                                  name="deskripsi" 
                                                  rows="4"
                                                  placeholder="Tulis deskripsi kategori (opsional)">{{ old('deskripsi') }}</textarea>
                                        @error('deskripsi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Buttons --}}
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Simpan
                                        </button>
                                        <a href="{{ route('kategoris.index') }}" class="btn btn-secondary">
                                            <i class="bi bi-arrow-left"></i> Batal
                                        </a>
                                    </div>
                                </form>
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
