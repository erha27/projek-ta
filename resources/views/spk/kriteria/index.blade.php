<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Data Kriteria') }}
            </h2>
            <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-kriteria')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-md font-medium text-sm flex items-center transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kriteria
            </button>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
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
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-16">ID</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Kriteria</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aspek</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis Target</th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Nilai Target</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($kriterias as $index => $kriteria)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">
                                    K{{ $kriteria->id_kriteria }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 font-semibold">
                                    {{ $kriteria->nama_kriteria }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    @if($kriteria->aspek == 'Pedagogik')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ $kriteria->aspek }}</span>
                                    @elseif($kriteria->aspek == 'Profesional')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">{{ $kriteria->aspek }}</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">{{ $kriteria->aspek }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    @if($kriteria->jenis_target == 'Core')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Core Factor</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Secondary Factor</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-gray-900">
                                    {{ $kriteria->nilai_target }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button onclick="editKriteria({{ $kriteria->id_kriteria }}, '{{ addslashes($kriteria->nama_kriteria) }}', '{{ $kriteria->aspek }}', '{{ $kriteria->jenis_target }}', {{ $kriteria->nilai_target }})" class="text-indigo-600 hover:text-indigo-900 mr-3 transition-colors" title="Edit">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('kriteria.destroy', $kriteria->id_kriteria) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kriteria ini?');">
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
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada data kriteria</h3>
                                    <p class="mt-1 text-sm text-gray-500">Silakan tambahkan data baru untuk memulai penilaian SPK.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($kriterias->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $kriterias->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Tambah Kriteria -->
    <x-modal name="add-kriteria" :show="$errors->any()" focusable>
        <form method="post" action="{{ route('kriteria.store') }}" class="p-6">
            @csrf
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                Tambah Data Kriteria
            </h2>

            <div class="mb-4">
                <x-input-label for="nama_kriteria" value="Nama Kriteria" />
                <x-text-input id="nama_kriteria" name="nama_kriteria" type="text" class="mt-1 block w-full" :value="old('nama_kriteria')" required placeholder="Misal: Kemampuan Pengelolaan Kelas" />
                <x-input-error :messages="$errors->get('nama_kriteria')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="aspek" value="Aspek Penilaian" />
                <select id="aspek" name="aspek" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                    <option value="" disabled selected>Pilih Aspek</option>
                    <option value="Pedagogik" {{ old('aspek') == 'Pedagogik' ? 'selected' : '' }}>Pedagogik</option>
                    <option value="Profesional" {{ old('aspek') == 'Profesional' ? 'selected' : '' }}>Profesional</option>
                    <option value="Sosial" {{ old('aspek') == 'Sosial' ? 'selected' : '' }}>Sosial & Kepribadian</option>
                </select>
                <x-input-error :messages="$errors->get('aspek')" class="mt-2" />
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <x-input-label for="jenis_target" value="Jenis Target" />
                    <select id="jenis_target" name="jenis_target" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="" disabled selected>Pilih Jenis</option>
                        <option value="Core" {{ old('jenis_target') == 'Core' ? 'selected' : '' }}>Core Factor</option>
                        <option value="Secondary" {{ old('jenis_target') == 'Secondary' ? 'selected' : '' }}>Secondary Factor</option>
                    </select>
                    <x-input-error :messages="$errors->get('jenis_target')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="nilai_target" value="Nilai Target" />
                    <select id="nilai_target" name="nilai_target" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="" disabled selected>Pilih Nilai</option>
                        <option value="1" {{ old('nilai_target') == '1' ? 'selected' : '' }}>1</option>
                        <option value="2" {{ old('nilai_target') == '2' ? 'selected' : '' }}>2</option>
                        <option value="3" {{ old('nilai_target') == '3' ? 'selected' : '' }}>3</option>
                        <option value="4" {{ old('nilai_target') == '4' ? 'selected' : '' }}>4</option>
                        <option value="5" {{ old('nilai_target') == '5' ? 'selected' : '' }}>5</option>
                    </select>
                    <x-input-error :messages="$errors->get('nilai_target')" class="mt-2" />
                </div>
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

    <!-- Modal Edit Kriteria -->
    <x-modal name="edit-kriteria" focusable>
        <form method="post" action="" id="edit-form" class="p-6">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                Edit Data Kriteria
            </h2>

            <div class="mb-4">
                <x-input-label for="edit_nama_kriteria" value="Nama Kriteria" />
                <x-text-input id="edit_nama_kriteria" name="nama_kriteria" type="text" class="mt-1 block w-full" required />
            </div>

            <div class="mb-4">
                <x-input-label for="edit_aspek" value="Aspek Penilaian" />
                <select id="edit_aspek" name="aspek" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                    <option value="Pedagogik">Pedagogik</option>
                    <option value="Profesional">Profesional</option>
                    <option value="Sosial">Sosial & Kepribadian</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <x-input-label for="edit_jenis_target" value="Jenis Target" />
                    <select id="edit_jenis_target" name="jenis_target" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="Core">Core Factor</option>
                        <option value="Secondary">Secondary Factor</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="edit_nilai_target" value="Nilai Target" />
                    <select id="edit_nilai_target" name="nilai_target" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>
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
        function editKriteria(id, nama, aspek, jenis, nilai) {
            let form = document.getElementById('edit-form');
            form.action = `/kriteria/${id}`;
            document.getElementById('edit_nama_kriteria').value = nama;
            document.getElementById('edit_aspek').value = aspek;
            document.getElementById('edit_jenis_target').value = jenis;
            document.getElementById('edit_nilai_target').value = nilai;
            
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'edit-kriteria' }));
        }
    </script>
</x-app-layout>
