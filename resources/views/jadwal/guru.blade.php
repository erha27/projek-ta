<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Jadwal Mengajar Anda') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 bg-indigo-50 flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold text-xl">
                        {{ substr($guru->nama_guru, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-indigo-900">{{ $guru->nama_guru }}</h3>
                        <p class="text-sm text-indigo-700">NIP: {{ $guru->nip ?? '-' }} | Mapel: {{ $guru->mata_pelajaran }}</p>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        @foreach($haris as $hari)
                            <div class="border border-gray-200 rounded-md overflow-hidden hover:shadow-md transition-shadow">
                                <div class="bg-gray-100 px-3 py-2 border-b border-gray-200 text-center font-bold text-gray-700 uppercase tracking-wider text-sm">
                                    {{ $hari }}
                                </div>
                                <div class="p-3 bg-white space-y-3">
                                    @if(isset($jadwalMatrix[$hari]))
                                        @foreach($jadwalMatrix[$hari] as $j)
                                            <div class="border-l-4 border-indigo-500 pl-3 py-2 bg-indigo-50/50 rounded-r-md">
                                                <div class="text-xs font-semibold text-indigo-600">
                                                    {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}
                                                </div>
                                                <div class="text-sm font-bold text-gray-900 mt-1">
                                                    Kelas {{ $j->kelas->nama_kelas }}
                                                </div>
                                                <div class="text-xs text-gray-600 mt-1">
                                                    {{ $j->mapel->nama_mapel }}
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center py-6 text-xs text-gray-400">
                                            - Libur / Tidak ada jadwal -
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
