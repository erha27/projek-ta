<aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col print:hidden">
    <div class="h-16 flex items-center px-4 border-b border-slate-800">
        <img src="{{ asset('images/logo-smpn2.png') }}" alt="Logo" class="w-8 h-8 mr-3 rounded-full bg-white p-0.5">
        <span class="text-sm font-bold tracking-wider text-indigo-400">SIAK SMPN 2 CIBINONG</span>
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
                @php
                    $isKelolaActive = request()->routeIs('kriteria.*') || request()->routeIs('bobot_gap.*') || request()->routeIs('penilaian.*');
                @endphp
                <div x-data="{ open: {{ $isKelolaActive ? 'true' : 'false' }} }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2 mt-1 text-sm font-medium text-gray-300 hover:bg-slate-800 hover:text-white rounded-md transition-colors {{ $isKelolaActive ? 'bg-slate-800 text-white' : '' }}">
                        <div class="flex items-center">
                            <svg class="mr-3 h-5 w-5 text-gray-400 group-hover:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Kelola Kriteria & Bobot
                        </div>
                        <svg :class="{'rotate-180': open, 'rotate-0': !open}" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="pl-11 pr-2 py-1 space-y-1" style="display: none;">
                        <a href="{{ route('kriteria.index') }}" class="block px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('kriteria.*') ? 'bg-slate-700 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }}">Kriteria</a>
                        <a href="{{ route('bobot_gap.index') }}" class="block px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('bobot_gap.*') ? 'bg-slate-700 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }}">Bobot GAP</a>
                        <a href="{{ route('penilaian.index') }}" class="block px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('penilaian.*') ? 'bg-slate-700 text-white' : 'text-gray-400 hover:bg-slate-800 hover:text-white' }}">Nilai Aktual</a>
                    </div>
                </div>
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
