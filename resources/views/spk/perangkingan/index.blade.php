<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4 print:hidden">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Hasil Perangkingan SPK (Data Saat Ini)') }}
            </h2>
            <div class="flex gap-4 items-center">
                @if(auth()->user()->role === 'staf_tu')
                <form action="{{ route('perangkingan.simpan-histori') }}" method="POST" class="flex items-center gap-2 bg-white p-1 rounded-lg border border-gray-200 shadow-sm">
                    @csrf
                    <input type="text" name="periode_ajaran" placeholder="Nama Tahun Ajaran (Misal: 2026/2027)" required class="border-0 focus:ring-0 text-sm py-2 px-3 w-64 bg-transparent" title="Masukkan nama periode sebelum menyimpan">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow-sm font-medium text-sm flex items-center transition-colors" title="Simpan seluruh mapel ke histori sekaligus">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Simpan Semua ke Histori
                    </button>
                </form>
                <form action="{{ route('perangkingan.reset') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin melakukan reset? Semua Nilai Aktual yang telah diisi akan dihapus secara permanen!');">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-lg shadow-sm font-medium text-sm flex items-center transition-colors">
                        <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Reset Penilaian
                    </button>
                </form>
                @endif
                
                <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-lg shadow-sm font-medium text-sm flex items-center transition-colors print:hidden">
                    <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-md shadow-sm print:hidden">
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

            @if(session('success'))
                <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm print:hidden">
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

            <!-- Filter Mata Pelajaran -->
            <div class="mb-6 bg-white p-5 rounded-xl shadow-sm border border-gray-100 print:hidden flex flex-col sm:flex-row sm:items-end gap-4 justify-between">
                <form action="{{ route('perangkingan.index') }}" method="GET" class="flex items-end gap-3 flex-1">
                    <div class="flex-1 max-w-md">
                        <label for="mapel" class="block text-sm font-bold text-gray-700 mb-1">Pilih Mata Pelajaran:</label>
                        <select id="mapel" name="mapel" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2">
                            <option value="">-- Silakan Pilih Mata Pelajaran --</option>
                            @foreach($mapels as $mapel)
                                <option value="{{ $mapel }}" {{ $selectedMapel == $mapel ? 'selected' : '' }}>{{ $mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg shadow-sm font-medium text-sm flex items-center transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Jalankan Algoritma SPK
                    </button>
                    @if($selectedMapel)
                    <a href="{{ route('perangkingan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg shadow-sm font-medium text-sm flex items-center transition-colors border border-gray-200">
                        Tutup
                    </a>
                    @endif
                </form>
            </div>

            @if(!$selectedMapel)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mb-4">
                            <svg class="h-12 w-12 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">Jalankan SPK Profile Matching</h3>
                        <p class="mt-2 text-sm text-gray-500 max-w-sm mx-auto">Silakan pilih Mata Pelajaran dari menu di atas, lalu klik tombol <b>Jalankan Algoritma SPK</b> untuk memproses nilai aktual menjadi hasil akhir / peringkat.</p>
                    </div>
                </div>
            @else
            <!-- Hasil Kalkulasi -->
            <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-md shadow-sm print:hidden">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-bold text-blue-800">Informasi Pembobotan</h3>
                        <div class="mt-2 text-sm text-blue-700 flex flex-wrap gap-x-6">
                            <p><strong>Aspek:</strong> Pedagogik (35%), Profesional (40%), Sosial & Kepribadian (25%)</p>
                            <p><strong>Faktor:</strong> Core Factor (60%), Secondary Factor (40%)</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                
                <!-- Print Header (Only visible on print) -->
                <div class="hidden print:block mb-8 bg-white">
                    <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-4">
                        <div class="text-center flex-1">
                            <h1 class="text-2xl font-bold uppercase tracking-wider text-black">PEMERINTAH DAERAH</h1>
                            <h2 class="text-3xl font-extrabold uppercase mt-1 text-black">DINAS PENDIDIKAN</h2>
                            <p class="text-sm mt-2 text-black">Jalan Pendidikan No. 123, Kota Pendidikan, Kode Pos 12345</p>
                            <p class="text-sm text-black">Telepon: (021) 1234567 | Email: info@sekolah.sch.id</p>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4 mb-6">
                        <h3 class="text-xl font-bold uppercase text-black underline">Laporan Keputusan SPK Penempatan Guru</h3>
                        <p class="text-md mt-1 text-black">Kalkulasi Data Saat Ini ({{ now()->format('d F Y') }})</p>
                    </div>
                </div>

                @if(count($hasilPerMapel) > 0)
                    @foreach($hasilPerMapel as $namaMapel => $hasil)
                        <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100 print:shadow-none print:border-0 print:mb-8 page-break-inside-avoid">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 print:bg-white print:border-0 print:px-0 flex justify-between items-center">
                                <h3 class="text-lg font-bold text-gray-800 print:text-black">Ranking Guru Mata Pelajaran: <span class="text-indigo-600 print:text-black">{{ $namaMapel }}</span></h3>
                            </div>
                            
                            <div class="overflow-x-auto print:overflow-visible">
                                <table class="min-w-full divide-y divide-gray-200 print:border print:border-black print:divide-black">
                                    <thead class="bg-gray-800 text-white print:bg-white print:text-black">
                                        <tr>
                                            <th rowspan="2" class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider border-r border-gray-700 print:border-black print:text-black">Rank</th>
                                            <th rowspan="2" class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider border-r border-gray-700 print:border-black print:text-black">Data Guru</th>
                                            <th colspan="3" class="px-6 py-2 text-center text-xs font-bold uppercase tracking-wider border-r border-gray-700 border-b border-gray-700 bg-gray-700 print:bg-white print:border-black print:text-black">Nilai Aspek</th>
                                            <th rowspan="2" class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider bg-indigo-600 print:bg-white print:border-l print:border-black print:text-black">Nilai Akhir</th>
                                        </tr>
                                        <tr>
                                            <th class="px-4 py-2 text-center text-xs font-semibold uppercase tracking-wider border-r border-gray-700 print:border-black print:text-black">Pedagogik</th>
                                            <th class="px-4 py-2 text-center text-xs font-semibold uppercase tracking-wider border-r border-gray-700 print:border-black print:text-black">Profesional</th>
                                            <th class="px-4 py-2 text-center text-xs font-semibold uppercase tracking-wider border-r border-gray-700 print:border-black print:text-black">Sosial</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200 print:divide-black">
                                        @foreach($hasil as $index => $row)
                                        <tr class="hover:bg-gray-50 transition-colors {{ $index < 3 ? 'bg-yellow-50 print:bg-transparent' : 'print:bg-transparent' }}">
                                            <td class="px-6 py-4 whitespace-nowrap text-center print:border-r print:border-black">
                                                @if($index == 0)
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-400 text-white font-bold shadow-sm print:hidden">1</span>
                                                    <span class="hidden print:inline text-black font-bold text-lg">1</span>
                                                @elseif($index == 1)
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-300 text-gray-700 font-bold shadow-sm print:hidden">2</span>
                                                    <span class="hidden print:inline text-black font-bold text-lg">2</span>
                                                @elseif($index == 2)
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-600 text-white font-bold shadow-sm print:hidden">3</span>
                                                    <span class="hidden print:inline text-black font-bold text-lg">3</span>
                                                @else
                                                    <span class="text-sm font-bold text-gray-500 print:hidden">{{ $index + 1 }}</span>
                                                    <span class="hidden print:inline text-black font-bold text-lg">{{ $index + 1 }}</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap print:border-r print:border-black print:whitespace-normal">
                                                <div class="text-sm font-bold text-gray-900 print:text-black">{{ $row['guru']->nama_guru }}</div>
                                                <div class="text-xs text-gray-500 mt-1 print:text-black">NIP: {{ $row['guru']->nip }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-700 border-l border-gray-200 print:border-l-0 print:border-r print:border-black print:text-black">
                                                {{ isset($row['perhitungan_aspek']['Pedagogik']) ? number_format($row['perhitungan_aspek']['Pedagogik']['nilai_aspek'], 2) : '-' }}
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-700 border-l border-gray-200 print:border-l-0 print:border-r print:border-black print:text-black">
                                                {{ isset($row['perhitungan_aspek']['Profesional']) ? number_format($row['perhitungan_aspek']['Profesional']['nilai_aspek'], 2) : '-' }}
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-700 border-l border-gray-200 print:border-l-0 print:border-r print:border-black print:text-black">
                                                {{ isset($row['perhitungan_aspek']['Sosial']) ? number_format($row['perhitungan_aspek']['Sosial']['nilai_aspek'], 2) : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center border-l border-gray-200 print:border-l-0 print:text-black">
                                                <span class="text-lg font-bold text-indigo-700 print:text-black">{{ number_format($row['nilai_akhir'], 3) }}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach

                    <!-- Print Signature Area -->
                    <div class="hidden print:block mt-12 w-full page-break-inside-avoid">
                        <div class="float-right text-center w-64 text-black">
                            <p>Ditetapkan di: Kota Pendidikan</p>
                            <p>Pada tanggal: {{ now()->format('d F Y') }}</p>
                            <br><br><br><br>
                            <p class="font-bold underline">Kepala Sekolah</p>
                            <p>NIP. 19700101 199001 1 001</p>
                        </div>
                        <div class="clear-both"></div>
                    </div>
                @else
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100">
                    <div class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum Ada Hasil Kalkulasi</h3>
                        <p class="mt-1 text-sm text-gray-500">Pastikan Anda telah mengisi nilai aktual untuk setidaknya satu guru dan kriteria sudah diatur.</p>
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
