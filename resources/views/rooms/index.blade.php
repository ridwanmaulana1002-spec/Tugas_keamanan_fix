<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manajemen Ruangan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="mx-auto py-4 px-4 sm:px-6 lg:px-8 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center justify-between py-5 mb-5">
                        {{-- Elemen untuk toolbar --}}
                        <div class="md:mt-0 sm:flex-none w-72">
                            <form action="{{ route('categories.index') }}" method="GET">
                                <input type="text" name="search" placeholder="Type for search then enter"
                                    class="w-full relative inline-flex items-center px-4 py-2 font-medium 
text-gray-700 bg-white border border-gray-300 leading-5 rounded-md hover:text-gray-500 
focus:outline-none focus:ring ring-gray-300 focus:border-indigo-300 active:bg-gray-100 
active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600 
dark:text-gray-300 dark:focus:border-indigo-700 dark:active:bg-gray-700 dark:active:text-gray-300" />
                            </form>
                        </div>
                        <div class="sm:ml-16 sm:mt-0 sm:flex-none">
                            <a type="button" href="{{ route('rooms.create') }}"
                                class="relative inline-flex items-center px-4 py-2 font-medium
                                text-gray-700 bg-white border border-gray-300 leading-5 rounded-md hover:text-gray-500
                                focus:outline-none focus:ring ring-gray-300 focus:border-indigo-300 active:bg-gray-100
                                active:text-gray-700 transition ease-in-out duration-150 dark:bg-gray-800 dark:border-gray-600
                                dark:text-gray-300 dark:focus:border-indigo-700 dark:active:bg-gray-700 dark:active:text-gray-300">
                                Add New
                            </a>
                        </div>
                    </div>
                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                        {{-- Elemen untuk tabel --}}
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500
                                dark:text-gray-400">
                            <thead class="text-sm text-gray-700 uppercase bg-white dark:bg-gray-800 ">
                                <tr
                                    class="bg-white border-t border-b dark:bg-gray-800
                                    dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <th scope="col" class="px-6 py-3 text-center">
                                        NO
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Kategori
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Nama Ruangan
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Deskripsi
                                    </th> 
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Kondisi
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Status
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-center">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rooms as $room)
                                <tr
                                    class="bg-white border-b dark:bg-gray-800 dark:border-gray-700
                                    hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td
                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap
                                        dark:text-white text-center">
                                        {{ ++$i }}
                                    </td>
                                    <td class="px-6 py-2 text-center">
                                        {{ $room->category->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-2 text-center">
                                        {{ $room->nameroom }}
                                    </td>
                                    <td class="px-6 py-2 text-center">
                                        {{ $room->Deskripsi }}
                                    </td>
                                    <td class="px-6 py-2 text-center">
                                        {{ $room->kondisi }}
                                    </td>
                                    <td class="px-6 py-2 text-center">
                                        {{ $room->status == 1 ? 'TRUE' : 'FALSE' }}
                                    </td>
                                    <td class="px-6 py-2 text-center">
                                        <form onsubmit="return confirm('Apakah Anda Yakin ingin menghapus data ini?');"
                                            action="{{ route('rooms.destroy', $room->id) }}"
                                            method="POST">
                                            <a href="{{ route('rooms.edit', $room->id) }}"
                                                class="focus:outline-none text-gray-50 bg-yellow-400
                                                hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300  font-medium rounded-lg text-xs px-5 py-2.5 me-2
                                                mb-2 dark:focus:ring-yellow-900">EDIT</a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="focus:outline-none text-white bg-red-700
                                                hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-xs px-5 py-2.5 me-2 mb-2
                                                dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900">
                                                HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400"> {{-- PERBAIKAN: colspan disesuaikan --}}
                                        Data Ruangan Belum Tersedia!
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="relative p-3">
                            {{ $rooms->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>