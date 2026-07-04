<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4 print:hidden">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ __('Histori SPK: Periode ') . $periode }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">Dihitung pada: {{ \Carbon\Carbon::parse($tanggal_hitung)->format('d F Y') }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('histori.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg shadow-md font-medium text-sm flex items-center transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
                <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg shadow-md font-medium text-sm flex items-center transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak Laporan
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-8">
                
                <!-- Print Header -->
                <div class="hidden print:block mb-8 bg-white">
                    <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-4">
                        <div class="text-center flex-1">
                            <h1 class="text-2xl font-bold uppercase tracking-wider text-black">PEMERINTAH DAERAH</h1>
                            <h2 class="text-3xl font-extrabold uppercase mt-1 text-black">DINAS PENDIDIKAN</h2>
                            <p class="text-sm mt-2 text-black">Jalan Pendidikan No. 123, Kota Pendidikan</p>
                        </div>
                    </div>
                    <div class="text-center mt-4 mb-6">
                        <h3 class="text-xl font-bold uppercase text-black underline">Laporan Histori Hasil Penempatan Guru Mata Pelajaran</h3>
                        <p class="text-md mt-1 text-black">Periode Ajaran: {{ $periode }}</p>
                    </div>
                </div>

                @forelse($hasilPerMapel as $mapel => $hasil)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 print:shadow-none print:border-0 print:mb-8 page-break-inside-avoid">
                        <div class="px-6 py-4 border-b border-gray-100 bg-indigo-50 print:bg-white print:border-b-2 print:border-black flex justify-between items-center">
                            <h3 class="text-lg font-bold text-indigo-900 print:text-black uppercase tracking-widest">MAPEL: {{ $mapel }}</h3>
                        </div>
                        
                        <div class="overflow-x-auto print:overflow-visible">
                            <table class="min-w-full divide-y divide-gray-200 print:border-collapse print:border print:border-black">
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
                                    @foreach($hasil as $item)
                                        <tr class="hover:bg-gray-50 transition-colors {{ $loop->iteration <= 3 ? 'bg-yellow-50 print:bg-transparent' : 'print:bg-transparent' }}">
                                            <td class="px-6 py-4 whitespace-nowrap text-center print:border-r print:border-black">
                                                @if($loop->iteration == 1)
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-400 text-white font-bold shadow-sm print:hidden">1</span>
                                                    <span class="hidden print:inline text-black font-bold text-lg">1</span>
                                                @elseif($loop->iteration == 2)
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-300 text-gray-700 font-bold shadow-sm print:hidden">2</span>
                                                    <span class="hidden print:inline text-black font-bold text-lg">2</span>
                                                @elseif($loop->iteration == 3)
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-600 text-white font-bold shadow-sm print:hidden">3</span>
                                                    <span class="hidden print:inline text-black font-bold text-lg">3</span>
                                                @else
                                                    <span class="text-gray-500 font-bold print:text-black">{{ $loop->iteration }}</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap print:border-r print:border-black">
                                                <div class="font-bold text-gray-900 print:text-black">{{ $item->guru->nama_guru }}</div>
                                                <div class="text-xs text-gray-500 mt-1 print:text-black"><span class="font-semibold">NIP:</span> {{ $item->guru->nip ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-center print:border-r print:border-black">
                                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-sm font-medium print:bg-transparent print:p-0">{{ $item->pedagogik ? number_format($item->pedagogik, 2) : '-' }}</span>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-center print:border-r print:border-black">
                                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-sm font-medium print:bg-transparent print:p-0">{{ $item->profesional ? number_format($item->profesional, 2) : '-' }}</span>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-center print:border-r print:border-black">
                                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-sm font-medium print:bg-transparent print:p-0">{{ $item->sosial ? number_format($item->sosial, 2) : '-' }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center bg-indigo-50/50 print:bg-transparent print:border-black">
                                                <span class="text-lg font-black text-indigo-700 print:text-black">{{ number_format($item->total_akhir, 3) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-white rounded-xl shadow-sm">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-1">Data Histori Kosong</h3>
                        <p class="text-gray-500">Tidak ada data hasil perhitungan SPK untuk periode ini.</p>
                    </div>
                @endforelse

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

            </div>
        </div>
    </div>
</x-app-layout>
