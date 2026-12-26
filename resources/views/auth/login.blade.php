<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Universitas Pendidikan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ash text-noir font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <header class="bg-white border-b border-silver">
            <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8 min-h-[64px] flex items-center justify-between gap-space-4">
                <a href="{{ route('home') }}" class="font-headline font-bold text-body-md tracking-tight text-noir">
                    UNIVERSITAS PENDIDIKAN
                </a>
                <a href="{{ route('home') }}" class="font-body text-body-sm font-medium text-charcoal hover:text-accent transition-colors duration-link-hover">
                    Kembali ke Beranda
                </a>
            </div>
        </header>

        <main class="flex-1 flex items-center justify-center px-space-4 py-space-12">
            <div class="w-full max-w-md bg-white border border-silver p-space-6 md:p-space-8 flex flex-col gap-space-6">
                <div class="flex flex-col gap-space-1">
                    <p class="font-label text-label-sm uppercase tracking-wider text-slate">Portal Admin</p>
                    <h1 class="font-headline text-headline-sm text-noir">Masuk ke Panel Admin</h1>
                    <p class="font-body text-body-sm text-slate">Gunakan akun admin atau editor yang terdaftar.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="border border-danger bg-white p-space-3">
                        @foreach ($errors->all() as $error)
                            <p class="font-body text-body-sm text-danger">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-space-4">
                    @csrf
                    <div class="flex flex-col gap-space-1">
                        <label for="email" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="w-full px-space-3 py-space-2 font-body text-body-md text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
                    </div>

                    <div class="flex flex-col gap-space-1">
                        <label for="password" class="font-label text-label-sm uppercase tracking-wider text-charcoal">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="w-full px-space-3 py-space-2 font-body text-body-md text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
                    </div>

                    <label class="inline-flex items-center gap-space-2 font-body text-body-sm text-charcoal">
                        <input type="checkbox" name="remember" value="1" class="border-silver text-accent focus:ring-0">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" class="bg-accent text-on-accent border border-accent px-space-4 py-space-3 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">
                        Masuk
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
