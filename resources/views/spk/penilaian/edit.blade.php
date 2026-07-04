<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('penilaian.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Input Nilai Aktual') }} - {{ $guru->nama_guru }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100 p-6">
                
                <div class="mb-6 bg-indigo-50 border border-indigo-100 rounded-lg p-4 flex flex-wrap gap-x-8 gap-y-2">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Nama Guru</p>
                        <p class="text-base font-bold text-gray-900">{{ $guru->nama_guru }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">NIP</p>
                        <p class="text-base font-bold text-gray-900">{{ $guru->nip }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Mata Pelajaran</p>
                        <p class="text-base font-bold text-gray-900">{{ $guru->mata_pelajaran ?? '-' }}</p>
                    </div>
                </div>

                <form action="{{ route('penilaian.update', $guru->id_guru) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @php
                        $currentAspek = '';
                    @endphp

                    @foreach($kriterias as $k)
                        @if($currentAspek != $k->aspek)
                            @if($currentAspek != '')
                                </div></div> <!-- End previous section -->
                            @endif
                            @php
                                $currentAspek = $k->aspek;
                            @endphp
                            
                            <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
                                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                                    <h3 class="text-lg font-bold text-gray-800">Aspek {{ $currentAspek }}</h3>
                                </div>
                                <div class="p-4 space-y-4">
                        @endif

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                            <div class="mb-2 sm:mb-0">
                                <label for="kriteria_{{ $k->id_kriteria }}" class="block text-sm font-medium text-gray-700">
                                    {{ $k->nama_kriteria }}
                                </label>
                                <p class="text-xs text-gray-500 mt-1">
                                    @if($k->jenis_target == 'Core')
                                        <span class="text-red-600 font-medium">Core Factor</span>
                                    @else
                                        <span class="text-gray-500 font-medium">Secondary Factor</span>
                                    @endif
                                    | Target: <span class="font-bold">{{ $k->nilai_target }}</span>
                                </p>
                            </div>
                            
                            <div class="w-full sm:w-1/3">
                                <select id="kriteria_{{ $k->id_kriteria }}" name="kriteria_{{ $k->id_kriteria }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    <option value="" disabled {{ !isset($nilaiAktual[$k->id_kriteria]) ? 'selected' : '' }}>Pilih Nilai (1-5)</option>
                                    <option value="1" {{ (isset($nilaiAktual[$k->id_kriteria]) && $nilaiAktual[$k->id_kriteria] == 1) ? 'selected' : '' }}>1 (Sangat Kurang)</option>
                                    <option value="2" {{ (isset($nilaiAktual[$k->id_kriteria]) && $nilaiAktual[$k->id_kriteria] == 2) ? 'selected' : '' }}>2 (Kurang)</option>
                                    <option value="3" {{ (isset($nilaiAktual[$k->id_kriteria]) && $nilaiAktual[$k->id_kriteria] == 3) ? 'selected' : '' }}>3 (Cukup)</option>
                                    <option value="4" {{ (isset($nilaiAktual[$k->id_kriteria]) && $nilaiAktual[$k->id_kriteria] == 4) ? 'selected' : '' }}>4 (Baik)</option>
                                    <option value="5" {{ (isset($nilaiAktual[$k->id_kriteria]) && $nilaiAktual[$k->id_kriteria] == 5) ? 'selected' : '' }}>5 (Sangat Baik)</option>
                                </select>
                                @error('kriteria_'.$k->id_kriteria)
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    @endforeach

                    @if(count($kriterias) > 0)
                        </div></div> <!-- End final section -->
                    @else
                        <div class="text-center py-8 text-gray-500">
                            Belum ada data kriteria. Silakan tambahkan kriteria terlebih dahulu.
                        </div>
                    @endif

                    <div class="mt-6 flex justify-end gap-3">
                        <a href="{{ route('penilaian.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Simpan Penilaian
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
