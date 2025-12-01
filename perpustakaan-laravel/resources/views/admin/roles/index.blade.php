<x-app-layout>
    <!-- Main Content with proper spacing -->
    <div class="pt-16 lg:pl-64 min-h-screen bg-gray-50">
        <!-- Page Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                        <i class="bi bi-shield-lock text-indigo-600"></i> {{ __('Manajemen Role & Permission') }}
                    </h2>
                    <a href="{{ route('admin.roles.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                        <i class="bi bi-plus-circle mr-2"></i> Tambah Role
                    </a>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4">
            <div class="max-w-7xl mx-auto">
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center">
                        <i class="bi bi-check-circle text-green-600 mr-3"></i>
                        <span class="text-green-800">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg flex items-center">
                        <i class="bi bi-exclamation-triangle text-red-600 mr-3"></i>
                        <span class="text-red-800">{{ session('error') }}</span>
                    </div>
                @endif

                <div class="bg-white overflow-hidden shadow-md sm:rounded-xl">
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">No</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Nama Role</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Permissions</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider">Total User</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($roles as $index => $role)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                                    {{ $index + 1 }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="font-semibold text-gray-900">{{ $role->name }}</span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex flex-wrap gap-2">
                                                    @forelse($role->permissions as $permission)
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                            {{ $permission->name }}
                                                        </span>
                                                    @empty
                                                        <span class="text-gray-500 text-sm">-</span>
                                                    @endforelse
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                                    {{ $role->users->count() }} user{{ $role->users->count() != 1 ? 's' : '' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    <a href="{{ route('admin.roles.show', $role->id) }}" class="inline-flex items-center px-3 py-1 rounded-lg text-blue-600 hover:bg-blue-50 transition">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="inline-flex items-center px-3 py-1 rounded-lg text-yellow-600 hover:bg-yellow-50 transition">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    @if(!in_array($role->name, ['Admin', 'Petugas', 'Mahasiswa']))
                                                    <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="inline"
                                                          onsubmit="return confirm('Yakin ingin menghapus role ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center px-3 py-1 rounded-lg text-red-600 hover:bg-red-50 transition">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-12 text-center">
                                                <div class="flex flex-col items-center justify-center">
                                                    <i class="bi bi-inbox text-4xl text-gray-300 mb-3"></i>
                                                    <p class="text-gray-500">Belum ada role.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>
