<x-app-layout>
    <!-- Main Content with proper spacing -->
    <div class="pt-16 lg:pl-64 min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Page Header -->
        <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
            <div class="px-4 sm:px-6 lg:px-8 py-4">
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    <i class="bi bi-people-fill text-indigo-600"></i> {{ __('Manajemen Anggota') }}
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
                        /* Dark mode overrides for Bootstrap blocks within Tailwind .dark */
                        .dark .card { background-color: #1f2937; border-color: #374151; color: #e5e7eb; }
                        .dark .card-body { background-color: #1f2937; }
                        .dark .form-label { color: #e5e7eb; }
                        .dark .form-select, .dark .form-control {
                            background-color: #111827; color: #e5e7eb; border-color: #374151;
                        }
                        .dark .form-select:focus, .dark .form-control:focus {
                            background-color: #111827; color: #fff; border-color: #6366f1; box-shadow: none;
                        }
                        .dark .btn-secondary { background-color: #374151; color: #e5e7eb; border-color: #4b5563; }
                        .dark .btn-secondary:hover { background-color: #4b5563; }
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

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0">
                                <i class="bi bi-people-fill text-primary"></i> Daftar Anggota
                            </h4>
                            @role('Admin')
                            <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary shadow-sm">
                                <i class="bi bi-person-plus"></i> Tambah Anggota
                            </a>
                            @endrole
                        </div>

                        {{-- Filter by Role --}}
                        <div class="card mb-3">
                            <div class="card-body">
                                <form method="GET" class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Filter by Role</label>
                                        <select name="role" class="form-select" onchange="this.form.submit()">
                                            <option value="">Semua Role</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" class="text-white">
                                    <tr>
                                        <th class="text-center" width="5%">No</th>
                                        <th width="20%">Nama</th>
                                        <th width="20%">Email</th>
                                        <th class="text-center" width="10%">NIM</th>
                                        <th width="15%">Program Studi</th>
                                        <th class="text-center" width="10%">Role</th>
                                        <th class="text-center" width="10%">Status</th>
                                        <th class="text-center" width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $index => $user)
                                        <tr class="border-bottom">
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark">{{ $users->firstItem() + $index }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-2" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                        <i class="bi bi-person-fill text-white"></i>
                                                    </div>
                                                    <strong class="text-dark">{{ $user->name }}</strong>
                                                </div>
                                            </td>
                                            <td class="text-muted">{{ $user->email }}</td>
                                            <td class="text-center text-muted">{{ $user->nim ?? '-' }}</td>
                                            <td class="text-muted">{{ $user->program_studi ?? '-' }}</td>
                                            <td class="text-center">
                                                @foreach($user->roles as $role)
                                                    <span class="badge" style="background-color: #e0e7ff; color: #4f46e5; border: 1px solid #4f46e5;">
                                                        <i class="bi bi-shield-check"></i> {{ $role->name }}
                                                    </span>
                                                @endforeach
                                            </td>
                                            <td class="text-center">
                                                @if($user->status == 'aktif')
                                                    <span class="badge" style="background-color: #d1fae5; color: #047857; border: 1px solid #047857;">
                                                        <i class="bi bi-check-circle"></i> Aktif
                                                    </span>
                                                @else
                                                    <span class="badge" style="background-color: #fee2e2; color: #b91c1c; border: 1px solid #b91c1c;">
                                                        <i class="bi bi-x-circle"></i> Nonaktif
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group shadow-sm">
                                                    <a href="{{ route('admin.anggota.show', $user->id) }}" class="btn btn-sm btn-info">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    @role('Admin')
                                                    <a href="{{ route('admin.anggota.edit', $user->id) }}" class="btn btn-sm btn-warning">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="{{ route('admin.anggota.destroy', $user->id) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Yakin ingin menghapus?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                    @endrole
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                                <p class="text-muted mt-2">Belum ada anggota.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">{{ $users->links() }}</div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
