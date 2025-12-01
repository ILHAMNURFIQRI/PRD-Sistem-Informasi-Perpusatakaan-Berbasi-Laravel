<x-app-layout>
    <!-- Main Content with proper spacing -->
    <div class="pt-16 lg:pl-64 min-h-screen bg-gray-50">
        <!-- Page Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-4 sm:px-6 lg:px-8 py-4">
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    <i class="bi bi-shield-lock text-indigo-600"></i> {{ __('Manajemen Role & Permission') }}
                </h2>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4">
            <div class="max-w-7xl mx-auto">
                <div class="bg-white overflow-hidden shadow-md sm:rounded-xl">
                    <div class="p-6">
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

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

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="mb-0">
                                    <i class="bi bi-list-ul text-primary"></i> Daftar Role
                                </h4>
                                <a href="{{ route('admin.role.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Tambah Role
                                </a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" class="text-white">
                                        <tr>
                                            <th class="text-center" width="5%">No</th>
                                            <th width="20%">Nama Role</th>
                                            <th width="45%">Permissions</th>
                                            <th class="text-center" width="10%">Total User</th>
                                            <th class="text-center" width="20%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($roles as $index => $role)
                                            <tr class="border-bottom">
                                                <td class="text-center">
                                                    <span class="badge bg-light text-dark">{{ $index + 1 }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="me-2" style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                                            <i class="bi bi-shield-fill text-white"></i>
                                                        </div>
                                                        <strong class="text-dark">{{ $role->name }}</strong>
                                                    </div>
                                                </td>
                                                <td>
                                                    @forelse($role->permissions as $permission)
                                                        <span class="badge me-1 mb-1" style="background-color: #06b6d4; color: #ffffff; border: 1px solid #0891b2;">
                                                            {{ $permission->name }}
                                                        </span>
                                                    @empty
                                                        <span class="text-muted">-</span>
                                                    @endforelse
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-dark">{{ $role->users->count() }} users</span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm shadow-sm">
                                                        <a href="{{ route('admin.role.edit', $role->id) }}" class="btn btn-warning">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <form action="{{ route('admin.role.destroy', $role->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4">
                                                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                                    <p class="text-muted mt-2">Belum ada role.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
