<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal Akademik Universitas Pendidikan - Platform terpadu untuk akses materi perkuliahan, berita kampus, dan informasi akademik">
    <title>@yield('title', 'Portal Akademik') - Universitas Pendidikan</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    
    <style>
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-weight: normal;
            font-style: normal;
            font-size: 20px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            vertical-align: middle;
        }
        [hidden] {
            display: none !important;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-noir font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white border-b border-silver sticky top-0 z-30">
            <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8 min-h-[64px] md:min-h-[72px] flex items-center justify-between gap-space-4">
                <div class="flex items-center gap-space-4">
                    <a href="{{ route('home') }}" class="font-headline font-bold text-body-md md:text-[18px] tracking-tight text-noir focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent">
                        UNIVERSITAS PENDIDIKAN
                    </a>
                </div>

                <nav role="navigation" aria-label="Navigasi Utama" class="hidden md:flex items-center gap-space-6 lg:gap-space-8">
                    <a href="{{ route('home') }}" class="font-body text-body-sm font-medium text-charcoal hover:text-accent transition-colors duration-link-hover py-space-1 @if(request()->routeIs('home')) font-semibold !text-accent border-b-2 border-accent @endif">
                        Beranda
                    </a>
                    <a href="{{ route('teaching-materials.index') }}" class="font-body text-body-sm font-medium text-charcoal hover:text-accent transition-colors duration-link-hover py-space-1 @if(request()->routeIs('teaching-materials.*')) font-semibold !text-accent border-b-2 border-accent @endif">
                        Repositori Perangkat Ajar
                    </a>
                    <a href="{{ route('news.index') }}" class="font-body text-body-sm font-medium text-charcoal hover:text-accent transition-colors duration-link-hover py-space-1 @if(request()->routeIs('news.*')) font-semibold !text-accent border-b-2 border-accent @endif">
                        Berita &amp; Pengumuman
                    </a>
                    <a href="#kontak" class="font-body text-body-sm font-medium text-charcoal hover:text-accent transition-colors duration-link-hover py-space-1">
                        Kontak
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="font-body text-body-sm font-semibold text-white bg-accent hover:bg-charcoal transition-colors duration-link-hover px-space-4 py-space-2">
                            Masuk
                        </a>
                    @else
                        @if(auth()->user()->hasRole(['admin', 'editor']))
                            <a href="{{ route('admin.dashboard') }}" class="font-body text-body-sm font-semibold text-accent border-b-2 border-accent hover:text-charcoal transition-colors duration-link-hover py-space-1 @if(request()->routeIs('admin.*')) font-bold @endif">
                                Admin
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="font-body text-body-sm font-medium text-charcoal hover:text-accent transition-colors duration-link-hover py-space-1 cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @endguest
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main role="main" class="flex-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer id="kontak" class="bg-charcoal text-on-charcoal py-space-12">
            <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-8 pb-space-10">
                    <div class="flex flex-col gap-space-3">
                        <h2 class="font-label text-label-sm uppercase tracking-wider text-white">UNIVERSITAS PENDIDIKAN</h2>
                        <p class="font-body text-body-sm text-silver">
                            Platform portal akademik resmi untuk dokumentasi perkuliahan dan informasi institusi.
                        </p>
                    </div>
                    <div class="flex flex-col gap-space-3">
                        <h2 class="font-label text-label-sm uppercase tracking-wider text-white">AKADEMIK</h2>
                        <ul class="flex flex-col gap-space-2 font-body text-body-sm text-silver">
                            <li><a href="{{ route('home') }}" class="hover:text-white transition-colors duration-link-hover">Program Studi</a></li>
                            <li><a href="{{ route('teaching-materials.index') }}" class="hover:text-white transition-colors duration-link-hover">Repositori Perangkat Ajar</a></li>
                            <li><a href="#" class="hover:text-white transition-colors duration-link-hover">Kalender Akademik</a></li>
                        </ul>
                    </div>
                    <div class="flex flex-col gap-space-3">
                        <h2 class="font-label text-label-sm uppercase tracking-wider text-white">INFORMASI</h2>
                        <ul class="flex flex-col gap-space-2 font-body text-body-sm text-silver">
                            <li><a href="{{ route('news.index') }}" class="hover:text-white transition-colors duration-link-hover">Berita Kampus</a></li>
                            <li><a href="{{ route('news.index') }}" class="hover:text-white transition-colors duration-link-hover">Pengumuman Resmi</a></li>
                            <li><a href="{{ route('home') }}#fasilitas" class="hover:text-white transition-colors duration-link-hover">Fasilitas Universitas</a></li>
                        </ul>
                    </div>
                    <div class="flex flex-col gap-space-3">
                        <h2 class="font-label text-label-sm uppercase tracking-wider text-white">KONTAK</h2>
                        <ul class="flex flex-col gap-space-2 font-body text-body-sm text-silver">
                            <li>Email: akademik@unpend.ac.id</li>
                            <li>Telepon: (021) 555-0148</li>
                            <li>Alamat: Jl. Pendidikan Raya No. 10</li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-slate pt-space-6 text-center">
                    <p class="font-body text-body-sm text-silver">
                        &copy; 2026 Universitas Pendidikan. Rifa Zahro (C030325040)
                    </p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
