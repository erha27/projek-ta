<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Data Mata Pelajaran') }}
            </h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-mapel')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-md font-medium text-sm flex items-center transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Mapel
            </button>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Alert Success -->
            @if(session('success'))
                <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Table Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-16">No</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode Mapel</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Mata Pelajaran</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($mapels as $index => $mapel)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $mapels->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                    {{ $mapel->kode_mapel }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                                    {{ $mapel->nama_mapel }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button onclick="editMapel({{ $mapel->id_mapel }}, '{{ $mapel->kode_mapel }}', '{{ addslashes($mapel->nama_mapel) }}')" class="text-indigo-600 hover:text-indigo-900 mr-3 transition-colors" title="Edit">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('mapel.destroy', $mapel->id_mapel) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 transition-colors" title="Hapus">
                                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada data mata pelajaran</h3>
                                    <p class="mt-1 text-sm text-gray-500">Silakan tambahkan data baru untuk memulai.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($mapels->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $mapels->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Tambah Mapel -->
    <x-modal name="add-mapel" :show="$errors->any()" focusable>
        <form method="post" action="{{ route('mapel.store') }}" class="p-6">
            @csrf
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                Tambah Mata Pelajaran Baru
            </h2>

            <div class="mb-4">
                <x-input-label for="kode_mapel" value="Kode Mata Pelajaran" />
                <x-text-input id="kode_mapel" name="kode_mapel" type="text" class="mt-1 block w-full" :value="old('kode_mapel')" required placeholder="Misal: MAT, IND, ING" />
                <x-input-error :messages="$errors->get('kode_mapel')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="nama_mapel" value="Nama Mata Pelajaran" />
                <x-text-input id="nama_mapel" name="nama_mapel" type="text" class="mt-1 block w-full" :value="old('nama_mapel')" required placeholder="Misal: Matematika" />
                <x-input-error :messages="$errors->get('nama_mapel')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Batal
                </x-secondary-button>

                <x-primary-button class="ms-3 bg-indigo-600 hover:bg-indigo-700">
                    Simpan Data
                </x-primary-button>
            </div>
        </form>
    </x-modal>

    <!-- Modal Edit Mapel -->
    <x-modal name="edit-mapel" focusable>
        <form method="post" action="" id="edit-form" class="p-6">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                Edit Data Mata Pelajaran
            </h2>

            <div class="mb-4">
                <x-input-label for="edit_kode_mapel" value="Kode Mata Pelajaran" />
                <x-text-input id="edit_kode_mapel" name="kode_mapel" type="text" class="mt-1 block w-full" required />
            </div>

            <div class="mb-4">
                <x-input-label for="edit_nama_mapel" value="Nama Mata Pelajaran" />
                <x-text-input id="edit_nama_mapel" name="nama_mapel" type="text" class="mt-1 block w-full" required />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Batal
                </x-secondary-button>

                <x-primary-button class="ms-3 bg-indigo-600 hover:bg-indigo-700">
                    Update Data
                </x-primary-button>
            </div>
        </form>
    </x-modal>

    <script>
        function editMapel(id, kode, nama) {
            let form = document.getElementById('edit-form');
            form.action = `/mapel/${id}`;
            document.getElementById('edit_kode_mapel').value = kode;
            document.getElementById('edit_nama_mapel').value = nama;
            
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'edit-mapel' }));
        }
    </script>
</x-app-layout>
