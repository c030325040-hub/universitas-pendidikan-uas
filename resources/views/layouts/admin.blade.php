<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Universitas Pendidikan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ash text-noir font-body antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <aside class="bg-white border-b md:border-b-0 md:border-r border-silver md:w-64 shrink-0">
            <div class="p-space-4 md:p-space-6 border-b border-silver">
                <a href="{{ route('admin.dashboard') }}" class="font-headline font-bold text-body-md tracking-tight text-noir">
                    UNIVERSITAS PENDIDIKAN
                </a>
                <p class="font-label text-label-sm uppercase tracking-wider text-slate mt-space-1">Panel Admin</p>
            </div>

            <nav aria-label="Navigasi Admin" class="p-space-4 md:p-space-6 flex flex-col gap-space-4">
                <a href="{{ route('admin.dashboard') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.dashboard') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">
                    Dashboard
                </a>

                @canany(['perangkatajar.lihat', 'berita.lihat', 'pengumuman.kelola'])
                <div class="flex flex-col gap-space-1">
                    <p class="font-label text-label-sm uppercase tracking-wider text-slate px-space-3">Konten Utama</p>
                    @can('perangkatajar.lihat')
                    <a href="{{ route('admin.teaching-materials.index') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.teaching-materials.*') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">
                        Perangkat Ajar
                    </a>
                    @endcan
                    @can('berita.lihat')
                    <a href="{{ route('admin.news.index') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.news.*') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">
                        Berita
                    </a>
                    @endcan
                    @can('pengumuman.kelola')
                    <a href="{{ route('admin.announcements.index') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.announcements.*') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">
                        Pengumuman
                    </a>
                    @endcan
                </div>
                @endcanany

                @can('konten.kelola')
                <div class="flex flex-col gap-space-1">
                    <p class="font-label text-label-sm uppercase tracking-wider text-slate px-space-3">Konten Situs</p>
                    <a href="{{ route('admin.hero-sliders.index') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.hero-sliders.*') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">Hero Slider</a>
                    <a href="{{ route('admin.leader-greetings.index') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.leader-greetings.*') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">Sambutan Pimpinan</a>
                    <a href="{{ route('admin.vision-missions.edit') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.vision-missions.*') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">Visi &amp; Misi</a>
                    <a href="{{ route('admin.study-programs.index') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.study-programs.*') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">Program Studi</a>
                    <a href="{{ route('admin.facilities.index') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.facilities.*') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">Fasilitas</a>
                    <a href="{{ route('admin.site-settings.edit') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.site-settings.*') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">Pengaturan Situs</a>
                </div>
                @endcan

                @can('pengguna.kelola')
                <div class="flex flex-col gap-space-1">
                    <p class="font-label text-label-sm uppercase tracking-wider text-slate px-space-3">Administrasi</p>
                    <a href="{{ route('admin.users.index') }}" class="font-body text-body-sm font-medium px-space-3 py-space-2 border-l-2 {{ request()->routeIs('admin.users.*') ? 'border-accent text-accent bg-accent-light' : 'border-transparent text-charcoal hover:bg-ash' }}">
                        Manajemen Pengguna
                    </a>
                </div>
                @endcan
            </nav>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="bg-white border-b border-silver">
                <div class="px-space-4 md:px-space-6 lg:px-space-8 py-space-4 flex flex-wrap items-center justify-between gap-space-4">
                    <div class="min-w-0">
                        <h1 class="font-headline text-title-lg text-noir truncate">@yield('heading', 'Dashboard Admin')</h1>
                        <p class="font-body text-body-sm text-slate">
                            {{ auth()->user()->name }}
                            &middot;
                            <span class="font-mono text-mono-sm uppercase">{{ auth()->user()->getRoleNames()->first() ?? 'pengguna' }}</span>
                        </p>
                    </div>
                    <div class="flex items-center gap-space-3">
                        <a href="{{ route('home') }}" class="border border-silver bg-white text-charcoal px-space-4 py-space-2 font-label text-label-md hover:border-accent transition-colors duration-state-change">
                            Lihat Situs
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-space-4 md:p-space-6 lg:p-space-8 flex flex-col gap-space-6">
                @if (session('success'))
                    <div role="status" class="border border-success bg-white p-space-4 font-body text-body-sm text-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="border border-danger bg-white p-space-4 font-body text-body-sm text-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
