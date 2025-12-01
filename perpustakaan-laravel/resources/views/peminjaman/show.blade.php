<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Detail Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                    <div class="mb-6 flex justify-center">
                        @if($peminjaman->status == 'PENDING')
                            <span class="inline-flex items-center rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 px-3 py-1 text-sm font-medium">STATUS: PENDING</span>
                        @elseif($peminjaman->status == 'DIPINJAM')
                            <span class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300 px-3 py-1 text-sm font-medium">STATUS: DIPINJAM</span>
                        @elseif($peminjaman->status == 'DIKEMBALIKAN')
                            <span class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300 px-3 py-1 text-sm font-medium">STATUS: DIKEMBALIKAN</span>
                        @elseif($peminjaman->status == 'DITOLAK')
                            <span class="inline-flex items-center rounded-full bg-rose-100 text-rose-800 dark:bg-rose-900/30 dark:text-rose-300 px-3 py-1 text-sm font-medium">STATUS: DITOLAK</span>
                        @endif
                    </div>

                    <h3 class="text-lg font-semibold mb-4">Informasi Buku</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="md:col-span-1 flex items-start justify-center">
                            @php $buku = $peminjaman->buku; @endphp
                            @if(method_exists($buku, 'hasCover') && $buku->hasCover())
                                <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover {{ $buku->judul }}" class="h-64 w-48 object-cover rounded-lg ring-1 ring-gray-200 dark:ring-gray-700 shadow-sm">
                            @else
                                <img src="{{ $buku->cover_url ?? asset('images/default-cover.png') }}" alt="Cover {{ $buku->judul }}" class="h-64 w-48 object-cover rounded-lg ring-1 ring-gray-200 dark:ring-gray-700 shadow-sm">
                            @endif
                        </div>
                        <div class="md:col-span-2">
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                                <div>
                                    <dt class="text-sm text-gray-500 dark:text-gray-400">Judul</dt>
                                    <dd class="mt-1 text-sm font-medium">{{ $peminjaman->buku->judul }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm text-gray-500 dark:text-gray-400">Penulis</dt>
                                    <dd class="mt-1 text-sm">{{ $peminjaman->buku->penulis }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm text-gray-500 dark:text-gray-400">Penerbit</dt>
                                    <dd class="mt-1 text-sm">{{ $peminjaman->buku->penerbit }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm text-gray-500 dark:text-gray-400">Tahun Terbit</dt>
                                    <dd class="mt-1 text-sm">{{ $peminjaman->buku->tahun_terbit }}</dd>
                                </div>
                                <div class="sm:col-span-2">
                                    <dt class="text-sm text-gray-500 dark:text-gray-400">Kategori</dt>
                                    <dd class="mt-1">
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300 px-2.5 py-1 text-xs font-medium">{{ $peminjaman->buku->kategori->nama ?? '-' }}</span>
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold mb-4">Detail Peminjaman</h3>
                    <div class="rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            <div class="grid grid-cols-1 sm:grid-cols-3">
                                <div class="bg-gray-50 dark:bg-gray-700/50 px-4 py-3 text-sm font-medium">Nama Peminjam</div>
                                <div class="sm:col-span-2 px-4 py-3 text-sm">{{ $peminjaman->user->name }}</div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3">
                                <div class="bg-gray-50 dark:bg-gray-700/50 px-4 py-3 text-sm font-medium">NIM</div>
                                <div class="sm:col-span-2 px-4 py-3 text-sm">{{ $peminjaman->user->nim ?? '-' }}</div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3">
                                <div class="bg-gray-50 dark:bg-gray-700/50 px-4 py-3 text-sm font-medium">Tanggal Pengajuan</div>
                                <div class="sm:col-span-2 px-4 py-3 text-sm">{{ $peminjaman->tanggal_pinjam ? date('d/m/Y', strtotime($peminjaman->tanggal_pinjam)) : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3">
                                <div class="bg-gray-50 dark:bg-gray-700/50 px-4 py-3 text-sm font-medium">Tanggal Wajib Kembali</div>
                                <div class="sm:col-span-2 px-4 py-3 text-sm">
                                    @if($peminjaman->tanggal_wajib_kembali)
                                        {{ date('d/m/Y', strtotime($peminjaman->tanggal_wajib_kembali)) }}
                                        @if($peminjaman->status == 'DIPINJAM')
                                            @php
                                                $today = now();
                                                $deadline = \Carbon\Carbon::parse($peminjaman->tanggal_wajib_kembali);
                                                $daysLeft = $today->diffInDays($deadline, false);
                                            @endphp
                                            @if($daysLeft < 0)
                                                <span class="ml-2 inline-flex items-center rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 px-2 py-0.5 text-xs font-medium">Terlambat {{ abs($daysLeft) }} hari</span>
                                            @elseif($daysLeft <= 3)
                                                <span class="ml-2 inline-flex items-center rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300 px-2 py-0.5 text-xs font-medium">{{ $daysLeft }} hari lagi</span>
                                            @else
                                                <span class="ml-2 inline-flex items-center rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 px-2 py-0.5 text-xs font-medium">{{ $daysLeft }} hari lagi</span>
                                            @endif
                                        @endif
                                    @else
                                        <em class="text-gray-500 dark:text-gray-400">Belum disetujui</em>
                                    @endif
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3">
                                <div class="bg-gray-50 dark:bg-gray-700/50 px-4 py-3 text-sm font-medium">Tanggal Kembali</div>
                                <div class="sm:col-span-2 px-4 py-3 text-sm">{{ $peminjaman->tanggal_kembali ? date('d/m/Y', strtotime($peminjaman->tanggal_kembali)) : '-' }}</div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3">
                                <div class="bg-gray-50 dark:bg-gray-700/50 px-4 py-3 text-sm font-medium">Status</div>
                                <div class="sm:col-span-2 px-4 py-3">
                                    @if($peminjaman->status == 'PENDING')
                                        <span class="inline-flex items-center rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 px-2.5 py-1 text-xs font-medium">PENDING - Menunggu Persetujuan</span>
                                    @elseif($peminjaman->status == 'DIPINJAM')
                                        <span class="inline-flex items-center rounded-full bg-sky-100 text-sky-800 dark:bg-sky-900/30 dark:text-sky-300 px-2.5 py-1 text-xs font-medium">DIPINJAM - Sedang Dipinjam</span>
                                    @elseif($peminjaman->status == 'DIKEMBALIKAN')
                                        <span class="inline-flex items-center rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 px-2.5 py-1 text-xs font-medium">DIKEMBALIKAN - Sudah Dikembalikan</span>
                                    @elseif($peminjaman->status == 'DITOLAK')
                                        <span class="inline-flex items-center rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 px-2.5 py-1 text-xs font-medium">DITOLAK - Pengajuan Ditolak</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($peminjaman->status == 'PENDING')
                        <div class="mt-6 rounded-md border border-emerald-200 dark:border-emerald-900/40 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-800 dark:text-emerald-200 px-4 py-3">
                            <strong>Informasi:</strong> Pengajuan peminjaman Anda sedang menunggu persetujuan dari petugas. Anda akan diberitahu melalui email jika pengajuan disetujui atau ditolak.
                        </div>
                    @elseif($peminjaman->status == 'DIPINJAM')
                        <div class="mt-6 rounded-md border border-emerald-200 dark:border-emerald-900/40 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-800 dark:text-emerald-200 px-4 py-3">
                            <strong>Penting:</strong> Harap kembalikan buku sebelum tanggal jatuh tempo untuk menghindari denda keterlambatan.
                        </div>
                    @elseif($peminjaman->status == 'DIKEMBALIKAN')
                        <div class="mt-6 rounded-md border border-emerald-200 dark:border-emerald-900/40 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-800 dark:text-emerald-200 px-4 py-3">
                            <strong>Terima kasih!</strong> Buku sudah dikembalikan. Anda dapat meminjam buku lain.
                        </div>
                    @elseif($peminjaman->status == 'DITOLAK')
                        <div class="mt-6 rounded-md border border-emerald-200 dark:border-emerald-900/40 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-800 dark:text-emerald-200 px-4 py-3">
                            <strong>Maaf:</strong> Pengajuan peminjaman Anda ditolak. Silakan hubungi petugas untuk informasi lebih lanjut.
                        </div>
                    @endif

                    <div class="mt-8">
                        <div class="rounded-lg border border-emerald-200 dark:border-emerald-900/40 bg-emerald-50 dark:bg-emerald-900/20 px-5 py-4">
                            <h4 class="text-sm font-semibold text-emerald-900 dark:text-emerald-200">Keterangan Status</h4>
                            <ul class="mt-2 text-sm text-emerald-800 dark:text-emerald-200 space-y-1 list-disc pl-5">
                                <li><span class="font-semibold">PENDING</span> - Pengajuan peminjaman menunggu persetujuan petugas</li>
                                <li><span class="font-semibold">DIPINJAM</span> - Buku sedang Anda pinjam, harap kembalikan sebelum tanggal jatuh tempo</li>
                                <li><span class="font-semibold">DIKEMBALIKAN</span> - Buku sudah dikembalikan</li>
                                <li><span class="font-semibold">DITOLAK</span> - Pengajuan peminjaman ditolak oleh petugas</li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('mahasiswa.peminjaman.index') }}" class="inline-flex items-center rounded-md bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-100 text-sm font-medium px-3 py-2">
                            Kembali ke Riwayat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
