<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Role Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-transparent dark:border-gray-700">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        /* Dark mode overrides for Bootstrap components */
                        .dark .card { background-color: #1f2937; border-color: #374151; color: #e5e7eb; }
                        .dark .card-body { background-color: #1f2937; }
                        .dark .form-label { color: #e5e7eb; }
                        .dark .form-control { background-color: #111827; color: #e5e7eb; border-color: #374151; }
                        .dark .form-control::placeholder { color: #9ca3af; }
                        .dark .form-control:focus { background-color: #111827; color: #fff; border-color: #6366f1; box-shadow: none; }
                        .dark .form-check-input { background-color: #111827; border-color: #4b5563; }
                        .dark .form-check-input:checked { background-color: #6366f1; border-color: #6366f1; }
                        .dark .border.rounded.p-3 { border-color: #374151 !important; }
                        .dark .btn-secondary { background-color: #374151; color: #e5e7eb; border-color: #4b5563; }
                        .dark .btn-secondary:hover { background-color: #4b5563; }
                        .dark .text-danger { color: #fca5a5 !important; }
                    </style>

                    <div class="container">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Form Tambah Role</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.roles.store') }}" method="POST">
                                    @csrf
                                    
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nama Role <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name') }}" 
                                               placeholder="Contoh: Editor, Reviewer" required>
                                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Permissions <span class="text-danger">*</span></label>
                                        <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                                            @foreach($permissions as $permission)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="permissions[]" value="{{ $permission->name }}" 
                                                           id="perm_{{ $permission->id }}"
                                                           {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                        {{ $permission->name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        @error('permissions')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Batal</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
