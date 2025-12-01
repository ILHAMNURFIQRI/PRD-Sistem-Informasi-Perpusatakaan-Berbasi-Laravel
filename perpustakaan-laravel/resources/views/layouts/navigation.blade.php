
<!-- Top Navigation Bar -->
<nav class="shadow-sm fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 dark:bg-gray-900 dark:border-gray-700 transition-colors">
    <div class="mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Mobile Sidebar Toggle -->
                <button data-sidebar-toggle @click="sidebarOpen = !sidebarOpen" class="text-gray-700 hover:bg-gray-100 p-2 rounded-lg transition lg:hidden">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Logo & Brand -->
                <div class="flex items-center ml-4 lg:ml-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group no-underline hover:no-underline">
                        <!-- Brand Icon -->
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-md ring-1 ring-white/40 flex items-center justify-center transform transition-transform group-hover:scale-105">
                            <i class="bi bi-journal-richtext text-white text-lg"></i>
                        </div>
                        <!-- Brand Text -->
                        <div class="hidden sm:block leading-tight">
                            <div class="text-gray-900 dark:text-gray-100 font-semibold text-lg tracking-tight">Manajemen Perpustakaan</div>
                            <div class="text-sm text-gray-500 dark:text-gray-300">Library Management System</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Right Side Navigation -->
            <div class="flex items-center space-x-3">
                <!-- Dark Mode Toggle (match welcome page styling) -->
                <button id="theme-toggle" type="button" aria-label="Toggle theme"
                        class="p-2 rounded-full border border-gray-200 bg-white text-gray-600 shadow-sm hover:scale-105 transition dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100">
                    <svg id="theme-icon-sun" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05 5.636 5.636m12.728 0-1.414 1.414M7.05 16.95l-1.414 1.414M12 8a4 4 0 100 8 4 4 0 000-8z" />
                    </svg>
                    <svg id="theme-icon-moon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-200 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                    </svg>
                </button>

                <!-- Notifications -->
                <div class="flex items-center space-x-2">
                <!-- Notifications -->
                <div x-data="{ 
                    open: false, 
                    notifications: [], 
                    unreadCount: 0,
                    loading: false,
                    async fetchNotifications() {
                        this.loading = true;
                        try {
                            const response = await fetch('{{ route('notifications.get') }}');
                            const data = await response.json();
                            this.notifications = data.notifications;
                            this.unreadCount = data.unreadCount;
                        } catch (error) {
                            console.error('Error fetching notifications:', error);
                        }
                        this.loading = false;
                    }
                }" 
                x-init="fetchNotifications(); setInterval(() => fetchNotifications(), 60000)" 
                @click.away="open = false" 
                class="relative">
                    <button @click="open = !open; if(open) fetchNotifications()" class="relative text-gray-700 hover:bg-gray-100 p-2 rounded-lg transition">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span x-show="unreadCount > 0" x-text="unreadCount > 9 ? '9+' : unreadCount" class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-500 rounded-full min-w-[18px]"></span>
                    </button>

                    <!-- Notification Dropdown -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-96 bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden z-50"
                         style="display: none;">
                        
                        <!-- Header -->
                        <div class="bg-gradient-to-r from-primary-500 to-purple-600 px-4 py-3">
                            <div class="flex items-center justify-between">
                                <h3 class="text-white font-semibold text-sm">Notifikasi</h3>
                                <span x-show="unreadCount > 0" class="bg-white text-primary-600 text-xs font-bold px-2 py-1 rounded-full" x-text="unreadCount + ' baru'"></span>
                            </div>
                        </div>

                        <!-- Notifications List -->
                        <div class="max-h-96 overflow-y-auto">
                            <template x-if="loading">
                                <div class="flex items-center justify-center py-8">
                                    <svg class="animate-spin h-8 w-8 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                            </template>

                            <template x-if="!loading && notifications.length === 0">
                                <div class="text-center py-8 px-4">
                                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-500">Tidak ada notifikasi</p>
                                </div>
                            </template>

                            <template x-if="!loading && notifications.length > 0">
                                <div>
                                    <template x-for="(notif, index) in notifications" :key="index">
                                        <a :href="notif.link" class="block hover:bg-gray-50 transition border-b border-gray-100 last:border-0">
                                            <div class="px-4 py-3">
                                                <div class="flex items-start space-x-3">
                                                    <!-- Icon -->
                                                    <div class="flex-shrink-0 mt-0.5">
                                                        <div :class="{
                                                            'bg-red-100 text-red-600': notif.type === 'danger',
                                                            'bg-yellow-100 text-yellow-600': notif.type === 'warning',
                                                            'bg-green-100 text-green-600': notif.type === 'success',
                                                            'bg-blue-100 text-blue-600': notif.type === 'info'
                                                        }" class="w-8 h-8 rounded-full flex items-center justify-center">
                                                            <template x-if="notif.icon === 'exclamation'">
                                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                                </svg>
                                                            </template>
                                                            <template x-if="notif.icon === 'clock'">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                                </svg>
                                                            </template>
                                                            <template x-if="notif.icon === 'check'">
                                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                                </svg>
                                                            </template>
                                                            <template x-if="notif.icon === 'alert'">
                                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                                </svg>
                                                            </template>
                                                            <template x-if="notif.icon === 'x-circle'">
                                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                                                </svg>
                                                            </template>
                                                        </div>
                                                    </div>
                                                    <!-- Content -->
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-medium text-gray-900" x-text="notif.title"></p>
                                                        <p class="text-sm text-gray-600 mt-0.5" x-text="notif.message"></p>
                                                        <p class="text-xs text-gray-400 mt-1" x-text="notif.time"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center space-x-3 text-gray-700 hover:bg-gray-100 px-3 py-2 rounded-lg transition">
                            <div class="h-8 w-8 rounded-full bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center shadow-sm">
                                <span class="text-white font-semibold text-sm">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </span>
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-gray-600">
                                    @foreach(Auth::user()->roles as $role)
                                        {{ $role->name }}
                                    @endforeach
                                </div>
                            </div>
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-gray-100">
                            <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">
                            <i class="bi bi-person-circle mr-2"></i>{{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="bi bi-box-arrow-right mr-2"></i>{{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>

<!-- Sidebar -->
<aside data-sidebar x-show="sidebarOpen" 
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="-translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="-translate-x-full"
       class="fixed top-16 left-0 bottom-0 z-40 w-64 bg-white shadow-xl transform lg:translate-x-0"
       @click.stop>
    
    <div class="h-full flex flex-col">
        <!-- Navigation Items -->
        <div class="flex-1 overflow-y-auto px-3 py-6 space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'font-semibold' : '' }}"
               style="color: {{ request()->routeIs('dashboard') ? '#435EBE' : '#6C757D' }}; background-color: {{ request()->routeIs('dashboard') ? 'rgba(67, 94, 190, 0.1)' : 'transparent' }};"
               onmouseover="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='rgba(67, 94, 190, 0.05)'; this.style.color='#435EBE'; }"
               onmouseout="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='transparent'; this.style.color='#6C757D'; }">
                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard</span>
            </a>

            @role('Mahasiswa')
            <!-- Katalog Buku -->
            <a href="{{ route('katalog.index') }}" 
               class="sidebar-link flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('katalog.*') ? 'font-semibold' : '' }}"
               style="color: {{ request()->routeIs('katalog.*') ? '#435EBE' : '#6C757D' }}; background-color: {{ request()->routeIs('katalog.*') ? 'rgba(67, 94, 190, 0.1)' : 'transparent' }};"
               onmouseover="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='rgba(67, 94, 190, 0.05)'; this.style.color='#435EBE'; }"
               onmouseout="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='transparent'; this.style.color='#6C757D'; }">
                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>Katalog Buku</span>
            </a>
            
            <!-- My Peminjaman -->
            <a href="{{ route('mahasiswa.peminjaman.index') }}" 
               class="sidebar-link flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('peminjaman.*') ? 'font-semibold' : '' }}"
               style="color: {{ request()->routeIs('peminjaman.*') ? '#435EBE' : '#6C757D' }}; background-color: {{ request()->routeIs('peminjaman.*') ? 'rgba(67, 94, 190, 0.1)' : 'transparent' }};"
               onmouseover="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='rgba(67, 94, 190, 0.05)'; this.style.color='#435EBE'; }"
               onmouseout="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='transparent'; this.style.color='#6C757D'; }">
                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span>My Peminjaman</span>
            </a>
            @endrole

            @role('Petugas|Admin')
            <!-- Divider -->
            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Management</p>
            </div>

            <!-- Kategori -->
            <a href="{{ route('kategoris.index') }}" 
               class="sidebar-link flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('kategoris.*') ? 'font-semibold' : '' }}"
               style="color: {{ request()->routeIs('kategoris.*') ? '#435EBE' : '#6C757D' }}; background-color: {{ request()->routeIs('kategoris.*') ? 'rgba(67, 94, 190, 0.1)' : 'transparent' }};"
               onmouseover="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='rgba(67, 94, 190, 0.05)'; this.style.color='#435EBE'; }"
               onmouseout="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='transparent'; this.style.color='#6C757D'; }">
                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                <span>Kategori</span>
            </a>

            <!-- Manajemen Anggota (lihat untuk Petugas & Admin) -->
            @role('Petugas|Admin')
            <a href="{{ route('admin.anggota.index') }}" 
               class="sidebar-link flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.anggota.*') ? 'font-semibold' : '' }}"
               style="color: {{ request()->routeIs('admin.anggota.*') ? '#435EBE' : '#6C757D' }}; background-color: {{ request()->routeIs('admin.anggota.*') ? 'rgba(67, 94, 190, 0.1)' : 'transparent' }};"
               onmouseover="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='rgba(67, 94, 190, 0.05)'; this.style.color='#435EBE'; }"
               onmouseout="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='transparent'; this.style.color='#6C757D'; }">
                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span>Manajemen Anggota</span>
            </a>
            @endrole

            <!-- Manajemen Buku -->
            <a href="{{ route('bukus.index') }}" 
               class="sidebar-link flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('bukus.*') ? 'font-semibold' : '' }}"
               style="color: {{ request()->routeIs('bukus.*') ? '#435EBE' : '#6C757D' }}; background-color: {{ request()->routeIs('bukus.*') ? 'rgba(67, 94, 190, 0.1)' : 'transparent' }};"
               onmouseover="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='rgba(67, 94, 190, 0.05)'; this.style.color='#435EBE'; }"
               onmouseout="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='transparent'; this.style.color='#6C757D'; }">
                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>Manajemen Buku</span>
            </a>

            <!-- Manajemen Transaksi -->
            <a href="{{ route('admin.transaksi.index') }}" 
               class="sidebar-link flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.transaksi.*') ? 'font-semibold' : '' }}"
               style="color: {{ request()->routeIs('admin.transaksi.*') ? '#435EBE' : '#6C757D' }}; background-color: {{ request()->routeIs('admin.transaksi.*') ? 'rgba(67, 94, 190, 0.1)' : 'transparent' }};"
               onmouseover="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='rgba(67, 94, 190, 0.05)'; this.style.color='#435EBE'; }"
               onmouseout="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='transparent'; this.style.color='#6C757D'; }">
                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span>Manajemen Transaksi</span>
            </a>

            <!-- Laporan - Admin & Petugas -->
            <a href="{{ route('admin.laporan.index') }}" 
               class="sidebar-link flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.laporan.*') ? 'font-semibold' : '' }}"
               style="color: {{ request()->routeIs('admin.laporan.*') ? '#435EBE' : '#6C757D' }}; background-color: {{ request()->routeIs('admin.laporan.*') ? 'rgba(67, 94, 190, 0.1)' : 'transparent' }};"
               onmouseover="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='rgba(67, 94, 190, 0.05)'; this.style.color='#435EBE'; }"
               onmouseout="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='transparent'; this.style.color='#6C757D'; }">
                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Laporan</span>
            </a>
            @endrole

            @role('Admin')
            <!-- Admin Only Section -->
            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Admin</p>
            </div>

            <!-- Manajemen Role -->
            <a href="{{ route('admin.roles.index') }}" 
               class="sidebar-link flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.roles.*') ? 'font-semibold' : '' }}"
               style="color: {{ request()->routeIs('admin.roles.*') ? '#435EBE' : '#6C757D' }}; background-color: {{ request()->routeIs('admin.roles.*') ? 'rgba(67, 94, 190, 0.1)' : 'transparent' }};"
               onmouseover="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='rgba(67, 94, 190, 0.05)'; this.style.color='#435EBE'; }"
               onmouseout="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='transparent'; this.style.color='#6C757D'; }">
                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>Manajemen Role</span>
            </a>

            <!-- Manajemen Permission -->
            <a href="{{ route('admin.permissions.index') }}" 
               class="sidebar-link flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.permissions.*') ? 'font-semibold' : '' }}"
               style="color: {{ request()->routeIs('admin.permissions.*') ? '#435EBE' : '#6C757D' }}; background-color: {{ request()->routeIs('admin.permissions.*') ? 'rgba(67, 94, 190, 0.1)' : 'transparent' }};"
               onmouseover="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='rgba(67, 94, 190, 0.05)'; this.style.color='#435EBE'; }"
               onmouseout="if(!this.classList.contains('font-semibold')) { this.style.backgroundColor='transparent'; this.style.color='#6C757D'; }">
                <svg class="h-5 w-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Manajemen Permission</span>
            </a>
            @endrole
        </div>

        <!-- Bottom Info -->
        <div class="px-4 py-4 border-t border-gray-200 bg-gray-50">
            <div class="text-xs text-gray-500 text-center">
                <p>© 2025 SIM Perpustakaan</p>
                <p class="text-gray-400">Version 1.0.0</p>
            </div>
        </div>
</aside>

<!-- Overlay for mobile -->
<div data-sidebar-overlay x-show="sidebarOpen" 
     x-transition:enter="transition-opacity ease-linear duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false"
     class="fixed inset-0 bg-gray-900 bg-opacity-50 z-30 lg:hidden top-16"></div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    /* Sidebar Link Hover Effect */
    .sidebar-link:not(.font-semibold):hover {
        background-color: rgba(67, 94, 190, 0.05) !important;
        color: #435EBE !important;
    }
    
    /* Smooth transition for all links */
    .sidebar-link, nav a {
        transition: all 0.2s ease-in-out;
    }
    /* Remove underline from nav brand and links */
    nav a { text-decoration: none !important; }
</style>
<script>
    (function() {
        const themeToggle = document.getElementById('theme-toggle');
        const themeIconSun = document.getElementById('theme-icon-sun');
        const themeIconMoon = document.getElementById('theme-icon-moon');

        function syncIcons() {
            const isDark = document.documentElement.classList.contains('dark');
            if (!themeIconSun || !themeIconMoon) return;
            if (isDark) {
                themeIconSun.classList.add('hidden');
                themeIconMoon.classList.remove('hidden');
            } else {
                themeIconSun.classList.remove('hidden');
                themeIconMoon.classList.add('hidden');
            }
        }

        // Initial icon sync based on early-applied theme
        syncIcons();

        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                const isDark = document.documentElement.classList.contains('dark');
                if (isDark) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
                syncIcons();
            });
        }
    })();
</script>
