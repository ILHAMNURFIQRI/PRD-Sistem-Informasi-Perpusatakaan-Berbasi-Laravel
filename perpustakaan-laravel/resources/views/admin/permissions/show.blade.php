<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-900 dark:text-gray-100 leading-tight">
            {{ __('Detail Permission') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-6 md:p-8">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Informasi Permission</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Nama</span>
                            <span class="text-gray-900 dark:text-gray-100 font-medium">{{ $permission->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-300">Guard</span>
                            <span class="text-gray-900 dark:text-gray-100 font-medium">{{ $permission->guard_name }}</span>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <a href="{{ route('admin.permissions.edit', $permission) }}" class="inline-flex items-center rounded-md bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-2">Edit</a>
                        <a href="{{ route('admin.permissions.index') }}" class="inline-flex items-center rounded-md bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-100 font-medium px-4 py-2">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

