<x-guest-layout>
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900">Daftar</h2>
        <p class="mt-2 text-sm text-gray-600">Buat akun baru untuk mengakses perpustakaan</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-sm font-semibold text-gray-700" />
            <x-text-input id="name" 
                class="block mt-2 w-full px-4 py-3 rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500 transition-colors" 
                type="text" 
                name="name" 
                :value="old('name')" 
                required 
                autofocus 
                autocomplete="name"
                placeholder="Masukkan nama lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-sm font-semibold text-gray-700" />
            <x-text-input id="email" 
                class="block mt-2 w-full px-4 py-3 rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500 transition-colors" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autocomplete="username"
                placeholder="nama@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- NIM & Program Studi in Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- NIM -->
            <div>
                <x-input-label for="nim" :value="__('NIM')" class="text-sm font-semibold text-gray-700" />
                <x-text-input id="nim" 
                    class="block mt-2 w-full px-4 py-3 rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500 transition-colors" 
                    type="text" 
                    name="nim" 
                    :value="old('nim')" 
                    required 
                    autocomplete="off"
                    placeholder="Contoh: 123456789" />
                <x-input-error :messages="$errors->get('nim')" class="mt-2" />
            </div>

            <!-- Program Studi -->
            <div>
                <x-input-label for="program_studi" :value="__('Program Studi')" class="text-sm font-semibold text-gray-700" />
                <x-text-input id="program_studi" 
                    class="block mt-2 w-full px-4 py-3 rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500 transition-colors" 
                    type="text" 
                    name="program_studi" 
                    :value="old('program_studi')" 
                    required 
                    autocomplete="off"
                    placeholder="Contoh: Informatika" />
                <x-input-error :messages="$errors->get('program_studi')" class="mt-2" />
            </div>
        </div>

        <!-- Kontak -->
        <div>
            <x-input-label for="kontak" :value="__('Nomor Kontak')" class="text-sm font-semibold text-gray-700" />
            <x-text-input id="kontak" 
                class="block mt-2 w-full px-4 py-3 rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500 transition-colors" 
                type="text" 
                name="kontak" 
                :value="old('kontak')" 
                autocomplete="tel"
                placeholder="Contoh: 08123456789" />
            <x-input-error :messages="$errors->get('kontak')" class="mt-2" />
        </div>

        <!-- Password & Confirm Password in Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-sm font-semibold text-gray-700" />
                <x-text-input id="password" 
                    class="block mt-2 w-full px-4 py-3 rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500 transition-colors"
                    type="password"
                    name="password"
                    required 
                    autocomplete="new-password"
                    placeholder="Min. 8 karakter" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-sm font-semibold text-gray-700" />
                <x-text-input id="password_confirmation" 
                    class="block mt-2 w-full px-4 py-3 rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500 transition-colors"
                    type="password"
                    name="password_confirmation" 
                    required 
                    autocomplete="new-password"
                    placeholder="Ulangi password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full flex justify-center items-center px-4 py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-[1.02]">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                Daftar Sekarang
            </button>
        </div>

        <!-- Login Link -->
        <div class="text-center pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-primary-600 hover:text-primary-700 transition-colors">
                    Masuk di sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
