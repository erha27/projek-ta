<aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col print:hidden">
    <div class="h-16 flex items-center justify-center border-b border-slate-800">
        <span class="text-xl font-bold tracking-wider text-indigo-400">SPK GURU</span>
    </div>

    <div class="flex-1 overflow-y-auto py-4">
        <nav class="space-y-1 px-2">
            <!-- Global Menu (All roles) -->
            <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                <svg class="text-gray-400 group-hover:text-gray-300 mr-3 flex-shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
                Dashboard
            </x-nav-link>

            @if(auth()->user()->role === 'staf_tu')
                <!-- Staf TU Menu -->
                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Master Data</p>
                </div>
                <x-nav-link href="{{ route('guru.index') }}" :active="request()->routeIs('guru.*')">Data Guru</x-nav-link>
                <x-nav-link href="{{ route('mapel.index') }}" :active="request()->routeIs('mapel.*')">Data Mapel</x-nav-link>
                <x-nav-link href="{{ route('kelas.index') }}" :active="request()->routeIs('kelas.*')">Data Kelas</x-nav-link>
                <x-nav-link href="{{ route('jadwal.index') }}" :active="request()->routeIs('jadwal.*')">Jadwal Mengajar</x-nav-link>

                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sistem SPK</p>
                </div>
                <x-nav-link href="{{ route('kriteria.index') }}" :active="request()->routeIs('kriteria.*')">Kriteria & Target</x-nav-link>
                <x-nav-link href="{{ route('bobot_gap.index') }}" :active="request()->routeIs('bobot_gap.*')">Bobot GAP</x-nav-link>
                <x-nav-link href="{{ route('penilaian.index') }}" :active="request()->routeIs('penilaian.*')">Input Nilai Aktual</x-nav-link>
                <x-nav-link href="{{ route('perangkingan.index') }}" :active="request()->routeIs('perangkingan.*')">Jalankan SPK & Hasil</x-nav-link>
                <x-nav-link href="{{ route('histori.index') }}" :active="request()->routeIs('histori.*')">Histori SPK</x-nav-link>
            @endif

            @if(auth()->user()->role === 'kepala_sekolah')
                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Akademik</p>
                </div>
                <x-nav-link href="{{ route('jadwal.index') }}" :active="request()->routeIs('jadwal.*')">Jadwal Mengajar</x-nav-link>

                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Laporan SPK</p>
                </div>
                <x-nav-link href="{{ route('perangkingan.index') }}" :active="request()->routeIs('perangkingan.*')">Hasil Perangkingan</x-nav-link>
                <x-nav-link href="{{ route('histori.index') }}" :active="request()->routeIs('histori.*')">Histori SPK</x-nav-link>
            @endif

            @if(auth()->user()->role === 'guru')
                <div class="pt-4 pb-2">
                    <p class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Jadwal</p>
                </div>
                <x-nav-link href="{{ route('jadwal.index') }}" :active="request()->routeIs('jadwal.*')">Jadwal Mengajar Saya</x-nav-link>
            @endif
        </nav>
    </div>
</aside>
