<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAK SMPN 2 CIBINONG - Sistem Pendukung Keputusan</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .solid-nav {
            background-color: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }
        .hero-bg {
            background: #f8fafc;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 32px 32px;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-white overflow-x-hidden selection:bg-indigo-500 selection:text-white">

    <!-- Navbar -->
    <nav class="solid-nav fixed w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-smpn2.png') }}" alt="Logo SMPN 2 Cibinong" class="w-10 h-10 object-contain">
                    <span class="font-extrabold text-xl tracking-tight text-gray-900">SIAK<span class="text-indigo-600">SMPN2</span></span>
                </div>
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-gray-700 hover:text-indigo-600 transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-indigo-600 transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 hero-bg min-h-[90vh] flex items-center border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                <!-- Text Content -->
                <div class="flex-1 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-indigo-100 shadow-sm mb-6">
                        <span class="flex h-2 w-2 relative">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                        </span>
                        <span class="text-xs font-bold text-indigo-700 uppercase tracking-wider">Sistem Penempatan Guru</span>
                    </div>
                    
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight mb-6">
                        Sistem Informasi Akademik <br class="hidden lg:block" />
                        <span class="text-indigo-600">SMPN 2 Cibinong</span>
                    </h1>
                    
                    <p class="mt-4 max-w-2xl text-lg text-gray-600 mx-auto lg:mx-0 mb-10 leading-relaxed">
                        Tingkatkan objektivitas dan efisiensi dalam penempatan jadwal mengajar guru menggunakan algoritma kecerdasan buatan <span class="font-semibold text-gray-900">Profile Matching</span>.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start items-center gap-4">
                        <a href="{{ route('login') }}" class="px-8 py-4 w-full sm:w-auto text-center rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold shadow-md transition-all">
                            Mulai Sekarang
                        </a>
                        <a href="#features" class="px-8 py-4 w-full sm:w-auto text-center rounded-lg bg-white hover:bg-gray-50 text-gray-900 font-bold shadow-sm border border-gray-300 transition-all">
                            Pelajari Fitur
                        </a>
                    </div>
                </div>

                <!-- Graphic/Logo Content -->
                <div class="flex-1 flex justify-center lg:justify-end">
                    <div class="relative w-64 h-64 md:w-80 md:h-80 lg:w-96 lg:h-96 bg-white rounded-full shadow-2xl p-8 border-4 border-white flex items-center justify-center transform hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 rounded-full border border-gray-100"></div>
                        <img src="{{ asset('images/logo-smpn2.png') }}" alt="Logo SMPN 2 Cibinong Besar" class="w-full h-full object-contain relative z-10 drop-shadow-xl">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-extrabold text-gray-900 mb-4">Mengapa Menggunakan SPK Ini?</h2>
                <p class="text-lg text-gray-500">Sistem ini dirancang khusus untuk mempermudah tata usaha dan kepala sekolah dalam mengelola jadwal mengajar secara adil dan transparan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="p-8 bg-white rounded-2xl shadow-sm border border-gray-200 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 bg-indigo-50 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Algoritma Akurat</h3>
                    <p class="text-gray-600 leading-relaxed">Menggunakan metode Profile Matching yang membandingkan kompetensi aktual guru dengan kriteria ideal dari sekolah.</p>
                </div>

                <!-- Feature 2 -->
                <div class="p-8 bg-white rounded-2xl shadow-sm border border-gray-200 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 bg-indigo-50 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Cegah Bentrok Jadwal</h3>
                    <p class="text-gray-600 leading-relaxed">Validasi cerdas secara real-time yang mencegah staf TU menginputkan jadwal yang bertabrakan di hari dan jam yang sama.</p>
                </div>

                <!-- Feature 3 -->
                <div class="p-8 bg-white rounded-2xl shadow-sm border border-gray-200 hover:shadow-lg transition-all duration-300">
                    <div class="w-14 h-14 bg-indigo-50 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pelaporan Otomatis</h3>
                    <p class="text-gray-600 leading-relaxed">Hasil perhitungan dan data jadwal dapat dicetak langsung dalam format laporan yang rapi untuk Kepala Sekolah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-50 py-12 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center text-center md:text-left">
            <div class="flex items-center justify-center md:justify-start gap-3 mb-4 md:mb-0">
                <img src="{{ asset('images/logo-smpn2.png') }}" alt="Logo" class="w-6 h-6 object-contain grayscale opacity-60">
                <span class="font-bold text-gray-500 tracking-tight">SIAK SMPN 2</span>
            </div>
            <p class="text-gray-500 text-sm">
                &copy; {{ date('Y') }} Sistem Pendukung Keputusan Penempatan Guru. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>
