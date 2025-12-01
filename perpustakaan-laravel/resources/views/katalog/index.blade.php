<x-app-layout>
    <style>
        /* Custom Pagination Styles - Override default dark colors */
        .pagination-wrapper nav {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .pagination-wrapper .flex {
            gap: 0.5rem;
        }
        
        /* Reset all spans and links in pagination */
        .pagination-wrapper span,
        .pagination-wrapper a,
        .pagination-wrapper button {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0.5rem 0.75rem !important;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.5rem !important;
            transition: all 0.2s;
            text-decoration: none !important;
        }
        
        /* Normal pagination links - WHITE background with INDIGO text */
        .pagination-wrapper a,
        .pagination-wrapper span:not([aria-current]):not([aria-disabled]) {
            background-color: #ffffff !important;
            color: #4F46E5 !important;
            border: 1px solid #E5E7EB !important;
        }
        
        /* Hover state */
        .pagination-wrapper a:hover,
        .pagination-wrapper span:not([aria-current]):not([aria-disabled]):hover {
            background-color: #4F46E5 !important;
            color: #ffffff !important;
            border-color: #4F46E5 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        /* Active/Current page - GRADIENT background */
        .pagination-wrapper span[aria-current="page"],
        .pagination-wrapper .active {
            background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%) !important;
            color: #ffffff !important;
            border: 1px solid #4F46E5 !important;
            font-weight: 600;
        }
        
        /* Disabled state (prev/next when not available) */
        .pagination-wrapper span[aria-disabled="true"],
        .pagination-wrapper .disabled {
            background-color: #F3F4F6 !important;
            color: #9CA3AF !important;
            cursor: not-allowed !important;
            border: 1px solid #E5E7EB !important;
        }
        
        /* Container alignment */
        .pagination-wrapper .relative {
            display: flex;
            gap: 0.5rem;
        }
        
        /* Remove any dark text color */
        .pagination-wrapper * {
            color: inherit !important;
        }
        
        /* SVG icons in pagination */
        .pagination-wrapper svg {
            width: 1.25rem;
            height: 1.25rem;
        }
    </style>
    
    <!-- Main Content with proper spacing -->
    <div class="pt-16 lg:pl-64 min-h-screen bg-gray-50">
        <!-- Page Header -->
        <header class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg">
            <div class="px-4 sm:px-6 lg:px-8 py-6">
                <h2 class="font-bold text-3xl text-white leading-tight flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5zm0 18c-3.31 0-6-2.69-6-6V9.33l6-3 6 3V14c0 3.31-2.69 6-6 6z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                    Katalog Buku Perpustakaan
                </h2>
                <p class="text-indigo-100 mt-2">Jelajahi koleksi buku yang tersedia untuk dipinjam</p>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4 sm:p-6 lg:p-8">
            <div class="max-w-7xl mx-auto">
                <!-- Search & Filter Card -->
                <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                    <form action="{{ route('katalog.index') }}" method="GET">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Search Input -->
                            <div class="md:col-span-2">
                                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="bi bi-search"></i> Cari Buku
                                </label>
                                <input type="text" 
                                       name="search" 
                                       id="search"
                                       value="{{ request('search') }}"
                                       placeholder="Cari judul, penulis, penerbit, atau ISBN..."
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                            </div>
                            
                            <!-- Category Filter -->
                            <div>
                                <label for="kategori_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="bi bi-funnel"></i> Filter Kategori
                                </label>
                                <select name="kategori_id" 
                                        id="kategori_id"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex gap-3 mt-4">
                            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                                <i class="bi bi-search"></i> Cari
                            </button>
                            <a href="{{ route('katalog.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Results Info -->
                <div class="mb-4 flex justify-between items-center">
                    <p class="text-gray-600">
                        Menampilkan <span class="font-semibold">{{ $bukus->count() }}</span> dari <span class="font-semibold">{{ $bukus->total() }}</span> buku
                    </p>
                </div>

                <!-- Books Grid -->
                @if($bukus->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($bukus as $buku)
                            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                <!-- Book Cover -->
                                <div class="relative h-64 bg-gradient-to-br from-indigo-100 to-purple-100 overflow-hidden">
                                    @if($buku->cover)
                                        <img src="{{ $buku->cover_url }}"
                                             alt="{{ $buku->judul }}"
                                             class="w-full h-full object-cover"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="hidden items-center justify-center h-full absolute inset-0 bg-gradient-to-br from-indigo-100 to-purple-100">
                                            <svg class="w-24 h-24 text-indigo-300" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M21 4H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1zm-1 13H7V6h13v11z"/>
                                                <path d="M12 7h7v2h-7zm0 4h7v2h-7z"/>
                                                <path d="M3 8v11c0 1.1.9 2 2 2h13v-2H5V8H3z"/>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-center h-full">
                                            <svg class="w-24 h-24 text-indigo-300" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M21 4H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1zm-1 13H7V6h13v11z"/>
                                                <path d="M12 7h7v2h-7zm0 4h7v2h-7z"/>
                                                <path d="M3 8v11c0 1.1.9 2 2 2h13v-2H5V8H3z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    
                                    <!-- Stock Badge -->
                                    <div class="absolute top-3 right-3">
                                        @if($buku->stok > 0)
                                            <span class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full shadow-lg">
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-lg">
                                                Habis
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Book Info -->
                                <div class="p-4">
                                    <!-- Category Badge -->
                                    <div class="mb-2">
                                        <span class="inline-block px-2 py-1 bg-indigo-100 text-indigo-600 text-xs font-medium rounded">
                                            {{ $buku->kategori->nama ?? 'Uncategorized' }}
                                        </span>
                                    </div>

                                    <!-- Title -->
                                    <h3 class="font-bold text-gray-900 text-lg mb-2 line-clamp-2 min-h-[3.5rem]">
                                        {{ $buku->judul }}
                                    </h3>

                                    <!-- Author & Publisher -->
                                    <p class="text-sm text-gray-700 mb-1 flex items-center">
                                        <i class="bi bi-person mr-1"></i> 
                                        <span class="font-medium">{{ $buku->penulis }}</span>
                                    </p>
                                    <p class="text-sm text-gray-700 mb-3 flex items-center">
                                        <i class="bi bi-building mr-1"></i> 
                                        <span>{{ $buku->penerbit }}</span>
                                    </p>

                                    <!-- Stock Info -->
                                    <div class="flex items-center justify-between mb-4">
                                        <span class="text-sm font-semibold text-gray-700">
                                            Stok: <span class="text-indigo-600">{{ $buku->stok }}</span> buku
                                        </span>
                                    </div>

                                    <!-- View Detail Button -->
                                    <a href="{{ route('katalog.show', $buku->id) }}" 
                                       class="block w-full text-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition font-medium">
                                        <i class="bi bi-eye"></i> Lihat Detail
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        <div class="pagination-wrapper">
                            {{ $bukus->links() }}
                        </div>
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="bg-white rounded-xl shadow-md p-12 text-center">
                        <svg class="mx-auto h-24 w-24 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak ada buku ditemukan</h3>
                        <p class="text-gray-500 mb-4">Coba ubah filter atau kata kunci pencarian Anda</p>
                        <a href="{{ route('katalog.index') }}" class="inline-block px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                            <i class="bi bi-arrow-clockwise"></i> Reset Filter
                        </a>
                    </div>
                @endif
            </div>
        </main>
    </div>
</x-app-layout>
