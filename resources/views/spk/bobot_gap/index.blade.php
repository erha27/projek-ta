<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Data Bobot GAP') }}
            </h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-bobot')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-md font-medium text-sm flex items-center transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Bobot GAP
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

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider w-16">No</th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Selisih GAP</th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Bobot Nilai</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Keterangan</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($bobots as $index => $bobot)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                    {{ $bobots->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-bold text-gray-900">
                                    @if($bobot->selisih_gap > 0)
                                        <span class="text-green-600">+{{ $bobot->selisih_gap }}</span>
                                    @elseif($bobot->selisih_gap < 0)
                                        <span class="text-red-600">{{ $bobot->selisih_gap }}</span>
                                    @else
                                        <span>{{ $bobot->selisih_gap }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-indigo-600">
                                    {{ $bobot->bobot_nilai }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $bobot->keterangan }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button onclick="editBobot({{ $bobot->id_gap }}, {{ $bobot->selisih_gap }}, {{ $bobot->bobot_nilai }}, '{{ addslashes($bobot->keterangan) }}')" class="text-indigo-600 hover:text-indigo-900 mr-3 transition-colors" title="Edit">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('bobot_gap.destroy', $bobot->id_gap) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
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
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada data Bobot GAP</h3>
                                    <p class="mt-1 text-sm text-gray-500">Silakan tambahkan data baru untuk referensi kalkulasi SPK.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($bobots->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $bobots->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Tambah Bobot GAP -->
    <x-modal name="add-bobot" :show="$errors->any()" focusable>
        <form method="post" action="{{ route('bobot_gap.store') }}" class="p-6">
            @csrf
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                Tambah Bobot GAP
            </h2>

            <div class="mb-4">
                <x-input-label for="selisih_gap" value="Selisih GAP" />
                <x-text-input id="selisih_gap" name="selisih_gap" type="number" step="1" class="mt-1 block w-full" :value="old('selisih_gap')" required placeholder="Contoh: 0, 1, -1, 2, -2" />
                <x-input-error :messages="$errors->get('selisih_gap')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="bobot_nilai" value="Bobot Nilai" />
                <x-text-input id="bobot_nilai" name="bobot_nilai" type="number" step="0.1" class="mt-1 block w-full" :value="old('bobot_nilai')" required placeholder="Contoh: 5, 4.5, 4" />
                <x-input-error :messages="$errors->get('bobot_nilai')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="keterangan" value="Keterangan (Opsional)" />
                <x-text-input id="keterangan" name="keterangan" type="text" class="mt-1 block w-full" :value="old('keterangan')" placeholder="Contoh: Tidak ada selisih" />
                <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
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

    <!-- Modal Edit Bobot GAP -->
    <x-modal name="edit-bobot" focusable>
        <form method="post" action="" id="edit-form" class="p-6">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                Edit Data Bobot GAP
            </h2>

            <div class="mb-4">
                <x-input-label for="edit_selisih_gap" value="Selisih GAP" />
                <x-text-input id="edit_selisih_gap" name="selisih_gap" type="number" step="1" class="mt-1 block w-full" required />
            </div>

            <div class="mb-4">
                <x-input-label for="edit_bobot_nilai" value="Bobot Nilai" />
                <x-text-input id="edit_bobot_nilai" name="bobot_nilai" type="number" step="0.1" class="mt-1 block w-full" required />
            </div>

            <div class="mb-4">
                <x-input-label for="edit_keterangan" value="Keterangan (Opsional)" />
                <x-text-input id="edit_keterangan" name="keterangan" type="text" class="mt-1 block w-full" />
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
        function editBobot(id, selisih, bobot, ket) {
            let form = document.getElementById('edit-form');
            form.action = `/bobot_gap/${id}`;
            document.getElementById('edit_selisih_gap').value = selisih;
            document.getElementById('edit_bobot_nilai').value = bobot;
            document.getElementById('edit_keterangan').value = ket;
            
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'edit-bobot' }));
        }
    </script>
</x-app-layout>
