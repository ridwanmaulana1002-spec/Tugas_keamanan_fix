<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Update Ruangan') }} {{-- Judul disesuaikan --}}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-sm">
                <div class="mx-auto py-4 px-4 sm:px-6 lg:px-8 text-gray-900 dark:text-gray-100">
                    {{-- PERBAIKAN: Form action ke rooms.update, menggunakan $room->id --}}
                    <form method="POST" action="{{ route('rooms.update', $room->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mt-4">
                            <x-input-label for="CategoryID" :value="__('Kategori Ruangan')" /> {{-- Label disesuaikan --}}
                            <select id="CategoryID" name="CategoryID"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('CategoryID', $room->CategoryID) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('CategoryID')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="nameroom" :value="__('Nama Ruangan')" /> {{-- Label disesuaikan --}}
                            <x-text-input id="nameroom" class="block mt-1 w-full" type="text" name="nameroom"
                                :value="old('nameroom', $room->nameroom)" required autofocus /> {{-- Menggunakan $room->nameroom --}}
                            <x-input-error :messages="$errors->get('nameroom')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="Deskripsi" :value="__('Deskripsi')" />
                            <textarea id="Deskripsi" name="Deskripsi"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                rows="3">{{ old('Deskripsi', $room->Deskripsi) }}</textarea> {{-- Menggunakan $room->Deskripsi --}}
                            <x-input-error :messages="$errors->get('Deskripsi')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="kondisi" :value="__('Kondisi')" />
                            <select id="kondisi" name="kondisi"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">Pilih Kondisi</option>
                                <option value="baik" {{ old('kondisi', $room->kondisi) == 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak" {{ old('kondisi', $room->kondisi) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                <option value="perbaikan" {{ old('kondisi', $room->kondisi) == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                            </select>
                            <x-input-error :messages="$errors->get('kondisi')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label :value="__('Status')" />
                            <div class="flex items-center space-x-4 mt-2">
                                <label class="flex items-center">
                                    <input type="radio" name="status" value="1"
                                        {{ old('status', $room->status) == '1' ? 'checked' : '' }} {{-- Menggunakan $room->status --}}
                                        class="text-indigo-600 focus:ring-indigo-500 border-gray-300">
                                    <span class="ml-2">Aktif</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="status" value="0"
                                        {{ old('status', $room->status) == '0' ? 'checked' : '' }} {{-- Menggunakan $room->status --}}
                                        class="text-indigo-600 focus:ring-indigo-500 border-gray-300">
                                    <span class="ml-2">Nonaktif</span>
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('rooms.index') }}" {{-- PERBAIKAN: Kembali ke rooms.index --}}
                                class="inline-flex items-center px-4 py-2 bg-red-600 border
                                border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest
                                hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500
                                focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                {{ __('Batal') }}
                            </a>

                            <x-primary-button class="ms-4">
                                {{ __('Save') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>