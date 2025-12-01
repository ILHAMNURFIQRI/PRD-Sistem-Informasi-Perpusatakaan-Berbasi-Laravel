<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('My Peminjaman') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg border border-gray-200 dark:border-gray-700 overflow-visible">
                <div class="p-6 md:p-8 pb-10 text-gray-900 dark:text-gray-100">
                    {{-- Alerts --}}
                    @if(session('success'))
                        <div class="mb-4 rounded-md border border-green-200 dark:border-green-900/40 bg-green-50 dark:bg-green-900/20 text-green-800 dark:text-green-200 px-4 py-3">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 rounded-md border border-red-200 dark:border-red-900/40 bg-red-50 dark:bg-red-900/20 text-red-800 dark:text-red-200 px-4 py-3">
                            {{ session('error') }}
                        </div>
                    @endif
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Riwayat Peminjaman Saya</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Daftar semua peminjaman buku yang pernah Anda ajukan</p>
                    </div>
                    @if($peminjaman->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">No</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Buku</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Tanggal Pinjam</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Wajib Kembali</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Tanggal Kembali</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Status</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($peminjaman as $index => $item)
                                        <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                            <td class="px-4 py-4 text-sm text-gray-700 dark:text-gray-200">{{ $peminjaman->firstItem() + $index }}</td>
                                            <td class="px-4 py-4">
                                                <div class="flex items-center gap-3">
                                                    @php $buku = $item->buku; @endphp
                                                    @if(method_exists($buku, 'hasCover') && $buku->hasCover())
                                                        <img src="{{ asset('storage/' . $buku->cover) }}" alt="Cover {{ $buku->judul }}" class="h-16 w-12 rounded object-cover ring-1 ring-gray-200 dark:ring-gray-700">
                                                    @else
                                                        <img src="{{ $buku->cover_url ?? asset('images/default-cover.png') }}" alt="Cover {{ $buku->judul }}" class="h-16 w-12 rounded object-cover ring-1 ring-gray-200 dark:ring-gray-700">
                                                    @endif
                                                    <div>
                                                        <div class="font-medium text-gray-900 dark:text-gray-100">{{ $buku->judul }}</div>
                                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $buku->penulis }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700 dark:text-gray-200">{{ $item->tanggal_pinjam ? date('d/m/Y', strtotime($item->tanggal_pinjam)) : '-' }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-700 dark:text-gray-200">
                                                @if($item->tanggal_wajib_kembali)
                                                    {{ date('d/m/Y', strtotime($item->tanggal_wajib_kembali)) }}
                                                    @php
                                                        $today = now();
                                                        $deadline = \Carbon\Carbon::parse($item->tanggal_wajib_kembali);
                                                        $daysLeft = $today->diffInDays($deadline, false);
                                                    @endphp
                                                    @if($item->status == 'DIPINJAM')
                                                        @if($daysLeft < 0)
                                                            <div class="text-xs text-red-600 dark:text-red-400 mt-1">Terlambat {{ abs($daysLeft) }} hari</div>
                                                        @elseif($daysLeft <= 3)
                                                            <div class="text-xs text-amber-600 dark:text-amber-400 mt-1">{{ $daysLeft }} hari lagi</div>
                                                        @endif
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700 dark:text-gray-200">{{ $item->tanggal_kembali ? date('d/m/Y', strtotime($item->tanggal_kembali)) : '-' }}</td>
                                            <td class="px-4 py-4">
                                                @if($item->status == 'PENDING')
                                                    <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300 px-2.5 py-1 text-xs font-medium">PENDING</span>
                                                @elseif($item->status == 'DIPINJAM')
                                                    <span class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300 px-2.5 py-1 text-xs font-medium">DIPINJAM</span>
                                                @elseif($item->status == 'DIKEMBALIKAN')
                                                    <span class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300 px-2.5 py-1 text-xs font-medium">DIKEMBALIKAN</span>
                                                @elseif($item->status == 'DITOLAK')
                                                    <span class="inline-flex items-center rounded-full bg-rose-100 text-rose-800 dark:bg-rose-900/30 dark:text-rose-300 px-2.5 py-1 text-xs font-medium">DITOLAK</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4">
                                                <a href="{{ route('peminjaman.show', $item->id) }}" class="inline-flex items-center rounded-md bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-3 py-2">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($peminjaman->hasPages())
                            <div class="mt-4 flex items-center justify-between text-sm text-gray-600 dark:text-gray-300">
                                <div>
                                    Menampilkan {{ $peminjaman->firstItem() ?? 0 }} - {{ $peminjaman->lastItem() ?? 0 }} dari {{ $peminjaman->total() }} data
                                </div>
                                <div>
                                    {{ $peminjaman->links() }}
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="min-h-[280px] flex items-center justify-center">
                            <div class="text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700 text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-8 w-8">
                                        <path fill-rule="evenodd" d="M4.5 5.25A2.25 2.25 0 016.75 3h7.5A2.25 2.25 0 0116.5 5.25v13.5A2.25 2.25 0 0114.25 21h-7.5A2.25 2.25 0 014.5 18.75V5.25zm12-.75a.75.75 0 000 1.5h.75A2.25 2.25 0 0120 8.25v10.5A2.25 2.25 0 0117.75 21H6.75a.75.75 0 000 1.5h11A3.75 3.75 0 0021 18.75V8.25A3.75 3.75 0 0017.25 4.5H16.5z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <p class="mt-4 text-base font-medium text-gray-700 dark:text-gray-200">You have no loan history yet</p>
                                <div class="mt-6">
                                    <a href="{{ route('bukus.index') }}" class="inline-flex items-center rounded-md bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-2">
                                        View Book Catalog
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="mt-6">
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
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
    
