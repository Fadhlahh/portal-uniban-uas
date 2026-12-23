<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Resmi Universitas Negeri Banjarmasin') — UNIBAN</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-sans flex flex-col min-h-full antialiased selection:bg-accent/20 selection:text-primary">

    <!-- Header & Navigation Bar -->
    <header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-50 bg-primary/95 backdrop-blur-md text-white border-b border-white/10 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo & Brand -->
                <a href="{{ route('portal.index') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-accent flex items-center justify-center font-extrabold text-primary text-xl shadow-md group-hover:scale-105 transition-transform">
                        U
                    </div>
                    <div>
                        <span class="font-extrabold text-lg sm:text-xl tracking-tight text-white block">UNIBAN</span>
                        <span class="text-xs font-medium text-slate-300 hidden sm:block">Universitas Negeri Banjarmasin</span>
                    </div>
                </a>

                <!-- Desktop Navigation Menu -->
                <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                    <a href="{{ route('portal.index') }}" class="px-3 py-2 rounded-lg text-sm font-semibold text-slate-200 hover:text-white hover:bg-white/10 transition-colors {{ request()->routeIs('portal.index') ? 'bg-white/15 text-accent-bright' : '' }}">Beranda</a>
                    <a href="{{ route('portal.index') }}#visi-misi" class="px-3 py-2 rounded-lg text-sm font-semibold text-slate-200 hover:text-white hover:bg-white/10 transition-colors">Visi & Misi</a>
                    <a href="{{ route('portal.prodi') }}" class="px-3 py-2 rounded-lg text-sm font-semibold text-slate-200 hover:text-white hover:bg-white/10 transition-colors {{ request()->routeIs('portal.prodi*') ? 'bg-white/15 text-accent-bright' : '' }}">Program Studi</a>
                    <a href="{{ route('portal.kalender') }}" class="px-3 py-2 rounded-lg text-sm font-semibold text-slate-200 hover:text-white hover:bg-white/10 transition-colors flex items-center gap-1.5 {{ request()->routeIs('portal.kalender*') ? 'bg-white/15 text-accent-bright' : '' }}">
                        <span class="w-2 h-2 rounded-full bg-accent-bright animate-pulse"></span>
                        Kalender Akademik
                    </a>
                    <a href="{{ route('portal.berita') }}" class="px-3 py-2 rounded-lg text-sm font-semibold text-slate-200 hover:text-white hover:bg-white/10 transition-colors {{ request()->routeIs('portal.berita*') ? 'bg-white/15 text-accent-bright' : '' }}">Berita</a>
                    <a href="{{ route('portal.pengumuman') }}" class="px-3 py-2 rounded-lg text-sm font-semibold text-slate-200 hover:text-white hover:bg-white/10 transition-colors {{ request()->routeIs('portal.pengumuman*') ? 'bg-white/15 text-accent-bright' : '' }}">Pengumuman</a>
                    <a href="{{ route('portal.fasilitas') }}" class="px-3 py-2 rounded-lg text-sm font-semibold text-slate-200 hover:text-white hover:bg-white/10 transition-colors {{ request()->routeIs('portal.fasilitas*') ? 'bg-white/15 text-accent-bright' : '' }}">Fasilitas</a>
                </nav>

                <!-- Auth Action Button -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-accent text-on-accent font-bold text-sm shadow-md hover:bg-accent-bright transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 text-white font-semibold text-sm border border-white/20 hover:bg-white/20 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            Masuk Portal
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button (Hamburger) -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg text-slate-200 hover:text-white hover:bg-white/10 focus:outline-none" aria-label="Toggle Navigation">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div x-show="mobileMenuOpen" x-cloak x-transition class="md:hidden py-4 border-t border-white/10 space-y-2">
                <a href="{{ route('portal.index') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-200 hover:bg-white/10">Beranda</a>
                <a href="{{ route('portal.index') }}#visi-misi" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-200 hover:bg-white/10">Visi & Misi</a>
                <a href="{{ route('portal.prodi') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-200 hover:bg-white/10">Program Studi</a>
                <a href="{{ route('portal.kalender') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-accent-bright hover:bg-white/10 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-accent-bright"></span>
                    Kalender Akademik (Filter Semester)
                </a>
                <a href="{{ route('portal.berita') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-200 hover:bg-white/10">Berita Kampus</a>
                <a href="{{ route('portal.pengumuman') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-200 hover:bg-white/10">Pengumuman</a>
                <a href="{{ route('portal.fasilitas') }}" class="block px-4 py-2.5 rounded-lg text-base font-semibold text-slate-200 hover:bg-white/10">Fasilitas Kampus</a>
                
                <div class="pt-4 border-t border-white/10 px-4">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="w-full inline-flex justify-center items-center gap-2 px-4 py-3 rounded-xl bg-accent text-on-accent font-bold text-sm">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full inline-flex justify-center items-center gap-2 px-4 py-3 rounded-xl bg-white/10 text-white font-semibold text-sm border border-white/20">
                            Masuk Portal Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Body -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-primary text-slate-300 border-t border-white/10 pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <!-- Brand Info -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-accent flex items-center justify-center font-extrabold text-primary text-lg">
                            U
                        </div>
                        <span class="font-extrabold text-xl text-white tracking-tight">UNIBAN</span>
                    </div>
                    <p class="text-sm text-slate-300 max-w-md leading-relaxed">
                        {{ $setting->footer_description ?? 'Universitas Negeri Banjarmasin (UNIBAN) merupakan perguruan tinggi negeri yang berdedikasi menghasilkan lulusan berkompeten, berintegritas, dan siap bersaing di era digital.' }}
                    </p>
                    <div class="space-y-2 text-xs text-slate-300">
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $setting->address ?? 'Jl. Kayu Tangi No. 45, Banjarmasin Utara, Kota Banjarmasin' }}
                        </p>
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ $setting->email ?? 'humas@uniban.ac.id' }} | {{ $setting->phone ?? '(0511) 4368900' }}
                        </p>
                    </div>
                </div>

                <!-- Quick Navigation -->
                <div>
                    <h3 class="text-white font-bold text-sm tracking-wider uppercase mb-4">Navigasi Utama</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('portal.index') }}" class="hover:text-accent-bright transition-colors">Beranda</a></li>
                        <li><a href="{{ route('portal.prodi') }}" class="hover:text-accent-bright transition-colors">Program Studi</a></li>
                        <li><a href="{{ route('portal.kalender') }}" class="hover:text-accent-bright transition-colors">Kalender Akademik</a></li>
                        <li><a href="{{ route('portal.berita') }}" class="hover:text-accent-bright transition-colors">Berita Kampus</a></li>
                        <li><a href="{{ route('portal.pengumuman') }}" class="hover:text-accent-bright transition-colors">Pengumuman Resmi</a></li>
                        <li><a href="{{ route('portal.fasilitas') }}" class="hover:text-accent-bright transition-colors">Fasilitas Kampus</a></li>
                    </ul>
                </div>

                <!-- Special Module Highlight -->
                <div>
                    <h3 class="text-white font-bold text-sm tracking-wider uppercase mb-4">Modul Khusus UAS</h3>
                    <div class="bg-white/5 p-4 rounded-xl border border-white/10 space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-accent/20 text-accent-bright border border-accent/30">
                            academic_events
                        </span>
                        <p class="text-xs text-slate-300">
                            Kalender Akademik dengan Filter Semester (Ganjil, Genap, Pendek) & tahun akademik.
                        </p>
                        <a href="{{ route('portal.kalender') }}" class="text-xs font-bold text-accent-bright hover:underline inline-flex items-center gap-1 mt-1">
                            Buka Kalender &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Copyright Line -->
            <div class="border-t border-white/10 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4">
                <p>&copy; {{ date('Y') }} Universitas Negeri Banjarmasin (UNIBAN). Dikelola untuk UAS Praktik Web.</p>
                <p>Pengembang: <strong class="text-white">Akhmad Fadilah (NIM C050425003)</strong> | Dosen: Arifin Noor Asyikin</p>
            </div>
        </div>
    </footer>

</body>
</html>
