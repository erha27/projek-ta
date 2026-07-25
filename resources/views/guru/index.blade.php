<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Data Guru') }}
            </h2>
            <div class="flex gap-2">
                <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-guru')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg shadow-md font-medium text-sm flex items-center transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Guru
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Search & Group Bar -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
                <form method="GET" action="{{ route('guru.index') }}" class="flex flex-col gap-4">
                    <div class="w-full">
                        <x-text-input name="search" type="text" class="block w-full" placeholder="Cari nama atau NIP..." value="{{ request('search') }}" />
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
                            <select name="mapel" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full text-sm">
                                <option value="">Semua Mata Pelajaran</option>
                                @foreach($mapel_options as $opt)
                                    <option value="{{ $opt }}" {{ request('mapel') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1">
                            <select name="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full text-sm">
                                <option value="">Semua Status</option>
                                <option value="PNS" {{ request('status') == 'PNS' ? 'selected' : '' }}>PNS</option>
                                <option value="PPPK" {{ request('status') == 'PPPK' ? 'selected' : '' }}>PPPK</option>
                                <option value="Honorer" {{ request('status') == 'Honorer' ? 'selected' : '' }}>Honorer</option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <select name="jk" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full text-sm">
                                <option value="">Semua Jenis Kelamin</option>
                                <option value="L" {{ request('jk') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ request('jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <x-primary-button class="bg-gray-800 hover:bg-gray-700 whitespace-nowrap">Terapkan</x-primary-button>
                            @if(request('search') || request('mapel') || request('status') || request('jk'))
                                <a href="{{ route('guru.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150 whitespace-nowrap">Reset</a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-16">No</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Guru</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis Kelamin</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No Telp</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($gurus as $index => $guru)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $gurus->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">{{ $guru->nama_guru }}</div>
                                    <div class="text-xs text-gray-500">NIP: {{ $guru->nip }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $guru->mata_pelajaran ?: '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($guru->status_pegawai == 'PNS')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-md bg-blue-100 text-blue-800 border border-blue-200">PNS</span>
                                    @elseif($guru->status_pegawai == 'PPPK')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-md bg-teal-100 text-teal-800 border border-teal-200">PPPK</span>
                                    @elseif($guru->status_pegawai == 'Honorer')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-md bg-orange-100 text-orange-800 border border-orange-200">Honorer</span>
                                    @else
                                        <span class="text-xs text-gray-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($guru->jenis_kelamin == 'L')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Laki-laki</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-pink-100 text-pink-800">Perempuan</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $guru->no_tlp ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button onclick="editGuru({{ $guru->id_guru }}, '{{ addslashes($guru->nama_guru) }}', '{{ $guru->nip }}', '{{ $guru->jenis_kelamin }}', '{{ $guru->no_tlp }}', '{{ addslashes($guru->mata_pelajaran) }}', '{{ $guru->status_pegawai }}')" class="text-indigo-600 hover:text-indigo-900 mr-3 transition-colors" title="Edit">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('guru.destroy', $guru->id_guru) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data guru ini? Data akun dan profil akan terhapus.');">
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
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada data guru</h3>
                                    <p class="mt-1 text-sm text-gray-500">Silakan tambahkan data baru untuk memulai.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($gurus->hasPages())
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $gurus->links() }}
                </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Modal Tambah Guru -->
    <x-modal name="add-guru" :show="$errors->any()" focusable>
        <form method="post" action="{{ route('guru.store') }}" class="p-6">
            @csrf
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                Tambah Data Guru Baru
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nama -->
                <div>
                    <x-input-label for="nama" value="Nama Lengkap" />
                    <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama')" required />
                    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                </div>

                <!-- NIP -->
                <div>
                    <x-input-label for="nip" value="NIP" />
                    <x-text-input id="nip" name="nip" type="text" class="mt-1 block w-full" :value="old('nip')" required />
                    <x-input-error :messages="$errors->get('nip')" class="mt-2" />
                </div>

                <!-- Mata Pelajaran -->
                <div>
                    <x-input-label for="mata_pelajaran" value="Mata Pelajaran" />
                    <select id="mata_pelajaran" name="mata_pelajaran" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($all_mapels as $mapel)
                            <option value="{{ $mapel }}" {{ old('mata_pelajaran') == $mapel ? 'selected' : '' }}>{{ $mapel }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('mata_pelajaran')" class="mt-2" />
                </div>

                <!-- Status Pegawai -->
                <div>
                    <x-input-label for="status_pegawai" value="Status Pegawai (Opsional)" />
                    <select id="status_pegawai" name="status_pegawai" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        <option value="">-- Pilih Status --</option>
                        <option value="PNS" {{ old('status_pegawai') == 'PNS' ? 'selected' : '' }}>PNS</option>
                        <option value="PPPK" {{ old('status_pegawai') == 'PPPK' ? 'selected' : '' }}>PPPK</option>
                        <option value="Honorer" {{ old('status_pegawai') == 'Honorer' ? 'selected' : '' }}>Honorer</option>
                    </select>
                    <x-input-error :messages="$errors->get('status_pegawai')" class="mt-2" />
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <x-input-label for="jenis_kelamin" value="Jenis Kelamin" />
                    <select id="jenis_kelamin" name="jenis_kelamin" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                    <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
                </div>

                <!-- No Telp -->
                <div>
                    <x-input-label for="no_telp" value="No Telepon" />
                    <x-text-input id="no_telp" name="no_telp" type="text" class="mt-1 block w-full" :value="old('no_telp')" />
                    <x-input-error :messages="$errors->get('no_telp')" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 mb-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 mb-3 uppercase tracking-wider">Informasi Akun Login</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Username -->
                    <div>
                        <x-input-label for="username" value="Username" />
                        <x-text-input id="username" name="username" type="text" class="mt-1 block w-full bg-white" :value="old('username')" required />
                        <x-input-error :messages="$errors->get('username')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" value="Password Default" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full bg-white" required />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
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

    <!-- Modal Edit Guru -->
    <x-modal name="edit-guru" focusable>
        <form method="post" action="" id="edit-form" class="p-6">
            @csrf
            @method('PUT')
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                Edit Data Guru
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Nama -->
                <div>
                    <x-input-label for="edit_nama" value="Nama Lengkap" />
                    <x-text-input id="edit_nama" name="nama" type="text" class="mt-1 block w-full" required />
                </div>

                <!-- NIP -->
                <div>
                    <x-input-label for="edit_nip" value="NIP" />
                    <x-text-input id="edit_nip" name="nip" type="text" class="mt-1 block w-full" required />
                </div>

                <!-- Mata Pelajaran -->
                <div>
                    <x-input-label for="edit_mata_pelajaran" value="Mata Pelajaran (Opsional)" />
                    <select id="edit_mata_pelajaran" name="mata_pelajaran" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($all_mapels as $mapel)
                            <option value="{{ $mapel }}">{{ $mapel }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Pegawai -->
                <div>
                    <x-input-label for="edit_status_pegawai" value="Status Pegawai (Opsional)" />
                    <select id="edit_status_pegawai" name="status_pegawai" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        <option value="">-- Pilih Status --</option>
                        <option value="PNS">PNS</option>
                        <option value="PPPK">PPPK</option>
                        <option value="Honorer">Honorer</option>
                    </select>
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <x-input-label for="edit_jenis_kelamin" value="Jenis Kelamin" />
                    <select id="edit_jenis_kelamin" name="jenis_kelamin" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <!-- No Telp -->
                <div>
                    <x-input-label for="edit_no_telp" value="No Telepon" />
                    <x-text-input id="edit_no_telp" name="no_telp" type="text" class="mt-1 block w-full" />
                </div>
            </div>

            <div class="mt-6 mb-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
                <h3 class="text-sm font-semibold text-gray-700 mb-3 uppercase tracking-wider">Perbarui Akun Login (Opsional)</h3>
                <p class="text-xs text-gray-500 mb-3">Kosongkan jika tidak ingin mengubah username atau password.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Username -->
                    <div>
                        <x-input-label for="edit_username" value="Username Baru" />
                        <x-text-input id="edit_username" name="username" type="text" class="mt-1 block w-full bg-white" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="edit_password" value="Password Baru" />
                        <x-text-input id="edit_password" name="password" type="password" class="mt-1 block w-full bg-white" />
                    </div>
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
        function editGuru(id, nama, nip, jenis_kelamin, no_telp, mapel, status) {
            let form = document.getElementById('edit-form');
            form.action = `/guru/${id}`;
            
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_nip').value = nip;
            document.getElementById('edit_mata_pelajaran').value = mapel;
            document.getElementById('edit_status_pegawai').value = status;
            document.getElementById('edit_jenis_kelamin').value = jenis_kelamin;
            document.getElementById('edit_no_telp').value = no_telp;
            
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'edit-guru' }));
        }
    </script>
</x-app-layout>
