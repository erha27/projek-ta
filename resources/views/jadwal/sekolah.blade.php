<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4 print:hidden">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Jadwal Mengajar Sekolah') }}
            </h2>
            <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg shadow-md font-medium text-sm flex items-center transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Laporan
            </button>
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
                        <h3 class="text-xl font-bold uppercase text-black underline">Laporan Jadwal Mengajar Sekolah</h3>
                        <p class="text-md mt-1 text-black">Tahun Ajaran {{ now()->format('Y') }} / {{ now()->addYear()->format('Y') }}</p>
                    </div>
                </div>

                @forelse($kelases as $kelas)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 print:shadow-none print:border-0 print:mb-8 page-break-inside-avoid">
                        <div class="px-6 py-4 border-b border-gray-100 bg-indigo-50 print:bg-white print:border-b-2 print:border-black flex justify-between items-center print:px-0">
                            <h3 class="text-lg font-bold text-indigo-900 print:text-black uppercase tracking-widest">KELAS: {{ $kelas->nama_kelas }}</h3>
                        </div>
                        
                        <div class="p-6 print:px-0 print:pt-4">
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                                @foreach($haris as $hari)
                                    <div class="border border-gray-200 rounded-md overflow-hidden print:border-black">
                                        <div class="bg-gray-100 px-3 py-2 border-b border-gray-200 text-center font-bold text-gray-700 print:bg-white print:border-black print:text-black uppercase tracking-wider text-sm">
                                            {{ $hari }}
                                        </div>
                                        <div class="p-3 bg-white space-y-3 print:divide-y print:divide-gray-300">
                                            @if(isset($jadwalMatrix[$kelas->id_kelas][$hari]))
                                                @foreach($jadwalMatrix[$kelas->id_kelas][$hari] as $j)
                                                    <div class="border-l-4 border-indigo-500 pl-3 py-1 print:border-l-0 print:pl-0 print:pt-2">
                                                        <div class="text-xs font-semibold text-gray-500 print:text-black">
                                                            {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}
                                                        </div>
                                                        <div class="text-sm font-bold text-gray-900 mt-1 print:text-black">
                                                            {{ $j->mapel->nama_mapel }}
                                                        </div>
                                                        <div class="text-xs text-gray-600 mt-1 print:text-black">
                                                            {{ $j->guru->nama_guru }}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="text-center py-4 text-xs text-gray-400 print:text-black">
                                                    - Kosong -
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-white rounded-xl shadow-sm">
                        <p class="text-gray-500">Belum ada data kelas dan jadwal.</p>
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
