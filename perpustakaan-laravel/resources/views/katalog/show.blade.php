<x-app-layout>
    <!-- Main Content with proper spacing -->
    <div class="pt-16 lg:pl-64 min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Page Header -->
        <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
            <div class="px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                        <i class="bi bi-book text-indigo-600"></i> Detail Buku
                    </h2>
                    <a href="{{ route('katalog.index') }}" class="text-indigo-600 hover:text-indigo-500 font-medium dark:text-indigo-400 dark:hover:text-indigo-300">
                        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                    </a>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4 sm:p-6 lg:p-8">
            <div class="max-w-6xl mx-auto">
                
                {{-- Alert Messages --}}
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg animate-fadeIn dark:bg-green-900/30 dark:border-green-500/60">
                        <div class="flex items-center">
                            <i class="bi bi-check-circle text-green-500 text-xl mr-3"></i>
                            <p class="text-green-700 dark:text-green-200 font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg animate-fadeIn dark:bg-red-900/40 dark:border-red-500/70">
                        <div class="flex items-center">
                            <i class="bi bi-exclamation-triangle text-red-500 text-xl mr-3"></i>
                            <p class="text-red-700 dark:text-red-200 font-medium">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden border border-transparent dark:border-gray-700">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 p-8">
                        <!-- Book Cover -->
                        <div class="md:col-span-1">
                            <div class="sticky top-24">
                                <div class="relative rounded-xl overflow-hidden shadow-2xl bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-gray-700 dark:to-gray-900">
                                    @if($buku->cover)
                                        <img src="{{ $buku->cover_url }}"
                                             alt="{{ $buku->judul }}"
                                             class="w-full h-auto"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="hidden aspect-[3/4] items-center justify-center">
                                            <svg class="w-32 h-32 text-indigo-300" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M21 4H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1zm-1 13H7V6h13v11z"/>
                                                <path d="M12 7h7v2h-7zm0 4h7v2h-7z"/>
                                                <path d="M3 8v11c0 1.1.9 2 2 2h13v-2H5V8H3z"/>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="aspect-[3/4] flex items-center justify-center">
                                            <svg class="w-32 h-32 text-indigo-300" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M21 4H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a1 1 0 0 0 1-1V5a1 1 0 0 0-1-1zm-1 13H7V6h13v11z"/>
                                                <path d="M12 7h7v2h-7zm0 4h7v2h-7z"/>
                                                <path d="M3 8v11c0 1.1.9 2 2 2h13v-2H5V8H3z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Availability Status -->
                                <div class="mt-6 p-4 rounded-lg text-center {{ $buku->stok > 0 ? 'bg-green-50 border-2 border-green-200 dark:bg-green-900/20 dark:border-green-500/40' : 'bg-red-50 border-2 border-red-200 dark:bg-red-900/20 dark:border-red-500/40' }}">
                                    @if($buku->stok > 5)
                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-green-500 text-white">
                                            <i class="bi bi-check-circle-fill mr-2"></i>
                                            Tersedia ({{ $buku->stok }} buku)
                                        </span>
                                    @elseif($buku->stok > 0)
                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-yellow-500 text-white">
                                            <i class="bi bi-exclamation-circle-fill mr-2"></i>
                                            Stok Terbatas ({{ $buku->stok }} buku)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-red-500 text-white">
                                            <i class="bi bi-x-circle-fill mr-2"></i>
                                            Stok Habis
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Book Details -->
                        <div class="md:col-span-2">
                            <!-- Title & Category -->
                            <div class="mb-6">
                                <div class="mb-3">
                                    <span class="inline-block px-3 py-1 bg-indigo-100 text-indigo-600 text-sm font-semibold rounded-lg">
                                        {{ $buku->kategori->nama ?? 'Uncategorized' }}
                                    </span>
                                </div>
                                <h1 class="text-4xl font-bold text-gray-900 mb-3">{{ $buku->judul }}</h1>
                            </div>

                            <!-- Main Info Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-person text-indigo-600 text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium dark:text-gray-400">Penulis</p>
                                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $buku->penulis }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0 w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-building text-purple-600 text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium dark:text-gray-400">Penerbit</p>
                                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $buku->penerbit }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-calendar text-green-600 text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium dark:text-gray-400">Tahun Terbit</p>
                                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $buku->tahun_terbit }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-3">
                                    <div class="flex-shrink-0 w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-upc-scan text-yellow-600 text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium dark:text-gray-400">ISBN</p>
                                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $buku->isbn }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            @if($buku->deskripsi)
                            <div class="mb-8">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-3 flex items-center">
                                    <i class="bi bi-file-text text-indigo-600 mr-2"></i>
                                    Deskripsi
                                </h3>
                                <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700">
                                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $buku->deskripsi }}</p>
                                </div>
                            </div>
                            @endif

                            <!-- Action Buttons -->
                            <div class="flex gap-4">
                                <a href="{{ route('katalog.index') }}" 
                                   class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 dark:bg-gray-800 dark:text-gray-100 dark:hover:bg-gray-700 transition font-medium">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                
                                @role('Mahasiswa')
                                @if($buku->stok > 0)
                                    <form id="pinjamForm" action="{{ route('peminjaman.store') }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                        <button type="button" onclick="confirmPinjam()" 
                                                class="w-full px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition font-bold shadow-lg">
                                            <i class="bi bi-bookmark-plus"></i> Pinjam Buku Ini
                                        </button>
                                    </form>
                                @else
                                    <button disabled 
                                            class="flex-1 px-6 py-3 bg-gray-500 text-white rounded-lg cursor-not-allowed font-bold">
                                        <i class="bi bi-x-circle"></i> Stok Habis
                                    </button>
                                @endif
                                @endrole
                            </div>

                            <!-- Info Note -->
                            @role('Mahasiswa')
                            <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 dark:border-blue-400 rounded-r-lg">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="bi bi-info-circle text-blue-400 text-xl"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-blue-700 dark:text-blue-200">
                                            <strong>Informasi:</strong> Batas peminjaman adalah 7 hari. Pastikan mengembalikan buku tepat waktu.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endrole

                            <!-- AI Assistant Section -->
                            <div class="mt-8">
                                <div class="bg-gradient-to-br from-purple-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800 rounded-xl shadow-lg border border-purple-200 dark:border-purple-500/40 overflow-hidden">
                                    <!-- Header -->
                                    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                                                <i class="bi bi-robot text-purple-600 text-xl"></i>
                                            </div>
                                            <div class="ml-4">
                                                <h3 class="text-white font-bold text-lg">Asisten AI Perpustakaan</h3>
                                                <p class="text-purple-100 text-sm">Tanya apapun tentang buku ini</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Chat Input -->
                                    <div class="p-6">
                                        <form id="aiChatForm" onsubmit="askAI(event)">
                                            <div class="flex flex-col space-y-3">
                                                <div class="relative">
                                                    <textarea 
                                                        id="aiQuestion" 
                                                        name="question"
                                                        rows="3" 
                                                        class="w-full px-4 py-3 border-2 border-purple-200 dark:border-purple-500/60 dark:bg-gray-900 dark:text-gray-100 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none transition"
                                                        placeholder="Contoh: Berikan ringkasan buku ini, Berapa harga buku ini?, Apa tema utama buku ini?"
                                                        maxlength="500"
                                                        required></textarea>
                                                    <div class="absolute bottom-2 right-2 text-xs text-gray-400 dark:text-gray-500">
                                                        <span id="charCount">0</span>/500
                                                    </div>
                                                </div>
                                                
                                                <button 
                                                    type="submit" 
                                                    id="askButton"
                                                    class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold rounded-lg hover:from-purple-700 hover:to-indigo-700 transition shadow-lg flex items-center justify-center space-x-2">
                                                    <i class="bi bi-send-fill"></i>
                                                    <span>Tanya AI</span>
                                                </button>
                                            </div>
                                        </form>

                                        <!-- AI Response -->
                                        <div id="aiResponse" class="hidden mt-6">
                                            <div class="bg-white dark:bg-gray-900 rounded-lg border-2 border-purple-200 dark:border-purple-500/40 p-6 shadow-inner">
                                                <div class="flex items-start">
                                                    <div class="flex-shrink-0">
                                                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-full flex items-center justify-center">
                                                            <i class="bi bi-lightbulb-fill text-white text-sm"></i>
                                                        </div>
                                                    </div>
                                                    <div class="ml-4 flex-1">
                                                        <h4 class="font-bold text-gray-900 dark:text-gray-100 mb-2 flex items-center">
                                                            <span>Jawaban AI</span>
                                                            <button onclick="clearResponse()" class="ml-auto text-gray-400 hover:text-gray-600 transition">
                                                                <i class="bi bi-x-lg"></i>
                                                            </button>
                                                        </h4>
                                                        <div id="aiAnswerContent" class="text-gray-700 dark:text-gray-200 leading-relaxed whitespace-pre-wrap"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Loading State -->
                                        <div id="aiLoading" class="hidden mt-6">
                                            <div class="bg-white dark:bg-gray-900 rounded-lg border-2 border-purple-200 dark:border-purple-500/40 p-6">
                                                <div class="flex items-center justify-center space-x-3">
                                                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-purple-600"></div>
                                                    <span class="text-gray-600 dark:text-gray-300 font-medium">AI sedang berpikir...</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Error State -->
                                        <div id="aiError" class="hidden mt-6">
                                            <div class="bg-red-50 dark:bg-red-900/30 border-2 border-red-200 dark:border-red-500/60 rounded-lg p-4">
                                                <div class="flex items-start">
                                                    <i class="bi bi-exclamation-triangle-fill text-red-400 text-xl mr-3"></i>
                                                    <div>
                                                        <p class="text-red-800 dark:text-red-200 font-semibold">Terjadi Kesalahan</p>
                                                        <p id="aiErrorMessage" class="text-red-600 dark:text-red-200 text-sm mt-1"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tips -->
                                        <div class="mt-6 p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg border border-purple-200 dark:border-purple-500/40">
                                            <p class="text-sm text-purple-800 dark:text-purple-200">
                                                <i class="bi bi-lightbulb text-purple-600 mr-2"></i>
                                                <strong>Tips:</strong> Tanyakan tentang ringkasan buku, tema utama, tokoh, atau hal lain yang ingin kamu ketahui tentang buku ini.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- SweetAlert2 Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmPinjam() {
            Swal.fire({
                title: 'Konfirmasi Peminjaman',
                html: `
                    <div class="text-left">
                        <p class="mb-2"><strong>Judul:</strong> {{ $buku->judul }}</p>
                        <p class="mb-2"><strong>Penulis:</strong> {{ $buku->penulis }}</p>
                        <p class="mb-4"><strong>Stok Tersedia:</strong> {{ $buku->stok }} buku</p>
                        <p class="text-sm text-gray-600">Anda akan meminjam buku ini untuk jangka waktu 7 hari.</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4F46E5',
                cancelButtonColor: '#6B7280',
                confirmButtonText: '<i class="bi bi-check-circle"></i> Ya, Pinjam',
                cancelButtonText: '<i class="bi bi-x-circle"></i> Batal',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'px-6 py-2 rounded-lg font-semibold',
                    cancelButton: 'px-6 py-2 rounded-lg font-semibold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Submit form
                    document.getElementById('pinjamForm').submit();
                }
            });
        }

        // Auto hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('[class*="animate-fadeIn"]');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease-out';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            });

            // Character counter for AI question
            const textarea = document.getElementById('aiQuestion');
            const charCount = document.getElementById('charCount');
            
            if (textarea && charCount) {
                textarea.addEventListener('input', function() {
                    charCount.textContent = this.value.length;
                });
            }
        });

        // AI Chat Functions
        function askAI(event) {
            event.preventDefault();
            
            const form = document.getElementById('aiChatForm');
            const question = document.getElementById('aiQuestion').value.trim();
            const askButton = document.getElementById('askButton');
            const responseDiv = document.getElementById('aiResponse');
            const loadingDiv = document.getElementById('aiLoading');
            const errorDiv = document.getElementById('aiError');
            const answerContent = document.getElementById('aiAnswerContent');
            
            if (!question) {
                return;
            }

            // Hide previous states
            responseDiv.classList.add('hidden');
            errorDiv.classList.add('hidden');
            
            // Show loading
            loadingDiv.classList.remove('hidden');
            askButton.disabled = true;
            askButton.innerHTML = '<i class="bi bi-hourglass-split animate-spin"></i><span>Mengirim...</span>';

            // CSRF token
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Send request
            fetch('{{ route("katalog.askAI", $buku->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ question: question })
            })
            .then(response => response.json())
            .then(data => {
                loadingDiv.classList.add('hidden');
                
                if (data.success) {
                    answerContent.textContent = data.answer;
                    responseDiv.classList.remove('hidden');
                    
                    // Smooth scroll to response
                    setTimeout(() => {
                        responseDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }, 100);
                } else {
                    showError(data.error || 'Terjadi kesalahan saat memproses pertanyaan.');
                }
            })
            .catch(error => {
                loadingDiv.classList.add('hidden');
                showError('Gagal menghubungi server. Periksa koneksi internet Anda.');
                console.error('Error:', error);
            })
            .finally(() => {
                askButton.disabled = false;
                askButton.innerHTML = '<i class="bi bi-send-fill"></i><span>Tanya AI</span>';
            });
        }

        function showError(message) {
            const errorDiv = document.getElementById('aiError');
            const errorMessage = document.getElementById('aiErrorMessage');
            
            errorMessage.textContent = message;
            errorDiv.classList.remove('hidden');
            
            // Smooth scroll to error
            setTimeout(() => {
                errorDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
        }

        function clearResponse() {
            const responseDiv = document.getElementById('aiResponse');
            const textarea = document.getElementById('aiQuestion');
            const charCount = document.getElementById('charCount');
            
            responseDiv.classList.add('hidden');
            textarea.value = '';
            charCount.textContent = '0';
            textarea.focus();
        }
    </script>
</x-app-layout>
