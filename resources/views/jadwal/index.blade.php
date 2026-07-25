<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Kelola Jadwal Mengajar') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('jadwal.sekolah') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-md font-medium text-sm flex items-center transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Lihat Matriks Jadwal
                </a>
                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-jadwal')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg shadow-md font-medium text-sm flex items-center transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Tambah Jadwal
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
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

            @if(session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Guru & Mapel</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kelas</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Hari & Jam</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($jadwals as $index => $jadwal)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $jadwals->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">{{ $jadwal->guru->nama_guru }}</div>
                                    <div class="text-xs text-indigo-600 font-medium">{{ $jadwal->mapel->nama_mapel }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                    {{ $jadwal->kelas->nama_kelas }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-medium">{{ $jadwal->hari }}</div>
                                    <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <form action="{{ route('jadwal.destroy', $jadwal->id_jadwal) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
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
                                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada jadwal mengajar</h3>
                                    <p class="mt-1 text-sm text-gray-500">Silakan tambahkan data baru untuk memulai.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($jadwals->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $jadwals->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Tambah Jadwal -->
    <x-modal name="add-jadwal" :show="$errors->any()" focusable>
        <form method="post" action="{{ route('jadwal.store') }}" class="p-6">
            @csrf
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                Tambah Jadwal Mengajar
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4 col-span-2">
                    <x-input-label for="id_guru" value="Guru" />
                    <select id="id_guru" name="id_guru" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full" required>
                        <option value="">-- Pilih Guru --</option>
                        @foreach($gurus as $g)
                            <option value="{{ $g->id_guru }}" data-mapel="{{ $g->mata_pelajaran }}" {{ old('id_guru') == $g->id_guru ? 'selected' : '' }}>{{ $g->nama_guru }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('id_guru')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="id_mapel" value="Mata Pelajaran" />
                    <select id="id_mapel" name="id_mapel" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full" required>
                        <option value="">-- Pilih Mapel --</option>
                        @foreach($mapels as $m)
                            <option value="{{ $m->id_mapel }}" {{ old('id_mapel') == $m->id_mapel ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('id_mapel')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="id_kelas" value="Kelas" />
                    <select id="id_kelas" name="id_kelas" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelases as $k)
                            <option value="{{ $k->id_kelas }}" {{ old('id_kelas') == $k->id_kelas ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('id_kelas')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="hari" value="Hari" />
                    <select id="hari" name="hari" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full" required>
                        <option value="">-- Pilih Hari --</option>
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                            <option value="{{ $hari }}" {{ old('hari') == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('hari')" class="mt-2" />
                </div>
                
                <!-- Spacer for layout -->
                <div class="hidden md:block"></div>

                <div class="mb-4">
                    <x-input-label for="jam_mulai" value="Jam Mulai" />
                    <x-text-input id="jam_mulai" name="jam_mulai" type="time" class="mt-1 block w-full" :value="old('jam_mulai')" required />
                    <x-input-error :messages="$errors->get('jam_mulai')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="jam_selesai" value="Jam Selesai" />
                    <x-text-input id="jam_selesai" name="jam_selesai" type="time" class="mt-1 block w-full" :value="old('jam_selesai')" required />
                    <x-input-error :messages="$errors->get('jam_selesai')" class="mt-2" />
                </div>
            </div>

            <!-- Dynamic Conflict Warning -->
            <div id="conflict-warning" class="hidden mt-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded text-sm font-medium">
                <!-- Message goes here -->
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const guruSelect = document.getElementById('id_guru');
            const mapelSelect = document.getElementById('id_mapel');

            if (guruSelect && mapelSelect) {
                guruSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const guruMapel = selectedOption.getAttribute('data-mapel');
                    
                    if (guruMapel) {
                        for (let i = 0; i < mapelSelect.options.length; i++) {
                            // Enable only if text matches or it's the empty placeholder option
                            if (mapelSelect.options[i].text === guruMapel || mapelSelect.options[i].value === "") {
                                mapelSelect.options[i].disabled = false;
                                if (mapelSelect.options[i].text === guruMapel) {
                                    mapelSelect.selectedIndex = i;
                                }
                            } else {
                                mapelSelect.options[i].disabled = true;
                            }
                        }
                    } else {
                        mapelSelect.selectedIndex = 0;
                        for (let i = 0; i < mapelSelect.options.length; i++) {
                            mapelSelect.options[i].disabled = false;
                        }
                    }
                });
            }

            // Real-time Conflict Check
            const inputs = [
                document.getElementById('id_guru'),
                document.getElementById('id_kelas'),
                document.getElementById('hari'),
                document.getElementById('jam_mulai'),
                document.getElementById('jam_selesai')
            ];
            
            const submitBtn = document.querySelector('form[action="{{ route('jadwal.store') }}"] button[type="submit"]');
            const warningDiv = document.getElementById('conflict-warning');

            function checkConflict() {
                const id_guru = document.getElementById('id_guru').value;
                const id_kelas = document.getElementById('id_kelas').value;
                const hari = document.getElementById('hari').value;
                const jam_mulai = document.getElementById('jam_mulai').value;
                const jam_selesai = document.getElementById('jam_selesai').value;

                if (id_guru && id_kelas && hari && jam_mulai && jam_selesai) {
                    fetch(`{{ route('jadwal.check-conflict') }}?id_guru=${id_guru}&id_kelas=${id_kelas}&hari=${hari}&jam_mulai=${jam_mulai}&jam_selesai=${jam_selesai}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.conflict) {
                                warningDiv.innerHTML = data.message;
                                warningDiv.classList.remove('hidden');
                                submitBtn.disabled = true;
                                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                            } else {
                                warningDiv.classList.add('hidden');
                                warningDiv.innerHTML = '';
                                submitBtn.disabled = false;
                                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                            }
                        })
                        .catch(err => console.error(err));
                } else {
                    warningDiv.classList.add('hidden');
                    warningDiv.innerHTML = '';
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }

            inputs.forEach(input => {
                if (input) {
                    input.addEventListener('change', checkConflict);
                    // For text/time inputs, listen to input event as well
                    if (input.type === 'time') {
                        input.addEventListener('input', checkConflict);
                    }
                }
            });
        });
    </script>
</x-app-layout>
