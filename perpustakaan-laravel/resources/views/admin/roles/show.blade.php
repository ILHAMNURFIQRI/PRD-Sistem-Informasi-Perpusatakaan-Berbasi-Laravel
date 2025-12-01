<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Role') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

                    <div class="container">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="bi bi-shield-lock"></i> Informasi Role</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%" class="bg-light">Nama Role</th>
                                        <td><strong>{{ $role->name }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Permissions</th>
                                        <td>
                                            @foreach($role->permissions as $permission)
                                                <span class="badge bg-info me-1 mb-1">{{ $permission->name }}</span>
                                            @endforeach
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Total User</th>
                                        <td><span class="badge bg-secondary">{{ $role->users->count() }} users</span></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Dibuat Pada</th>
                                        <td>{{ $role->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>

                                {{-- Daftar User dengan Role Ini --}}
                                @if($role->users->count() > 0)
                                    <h6 class="mt-4 mb-3"><i class="bi bi-people"></i> User dengan Role {{ $role->name }}:</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama</th>
                                                    <th>Email</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($role->users as $index => $user)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $user->name }}</td>
                                                        <td>{{ $user->email }}</td>
                                                        <td>
                                                            @if($user->status == 'aktif')
                                                                <span class="badge bg-success">Aktif</span>
                                                            @else
                                                                <span class="badge bg-danger">Nonaktif</span>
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
                                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
