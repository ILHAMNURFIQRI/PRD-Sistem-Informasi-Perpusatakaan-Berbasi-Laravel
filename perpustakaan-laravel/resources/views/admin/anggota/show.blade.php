<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Anggota') }}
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
                                <h5 class="mb-0"><i class="bi bi-person-circle"></i> Informasi Anggota</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%" class="bg-light">Nama Lengkap</th>
                                        <td><strong>{{ $anggotum->name }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Email</th>
                                        <td>{{ $anggotum->email }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">NIM</th>
                                        <td>{{ $anggotum->nim ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Program Studi</th>
                                        <td>{{ $anggotum->program_studi ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Kontak</th>
                                        <td>{{ $anggotum->kontak ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Role</th>
                                        <td>
                                            @foreach($anggotum->roles as $role)
                                                <span class="badge bg-primary">{{ $role->name }}</span>
                                            @endforeach
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Status</th>
                                        <td>
                                            @if($anggotum->status == 'aktif')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-danger">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Email Verified</th>
                                        <td>
                                            @if($anggotum->email_verified_at)
                                                <span class="badge bg-success">Verified at {{ $anggotum->email_verified_at->format('d/m/Y H:i') }}</span>
                                            @else
                                                <span class="badge bg-warning">Not Verified</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Last Login</th>
                                        <td>{{ $anggotum->last_login_at ? $anggotum->last_login_at->format('d/m/Y H:i') : 'Belum pernah login' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Terdaftar Sejak</th>
                                        <td>{{ $anggotum->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>

                                {{-- Action Buttons --}}
                                <div class="d-flex gap-2 mt-4">
                                    @role('Admin')
                                    <a href="{{ route('admin.anggota.edit', $anggotum->id) }}" class="btn btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    @endrole
                                    <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">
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
