@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<section class="bg-ash border-b border-silver py-space-16 md:py-space-24">
    <div class="max-w-[720px] mx-auto px-space-4 md:px-space-6 flex flex-col gap-space-4">
        <p class="font-mono text-mono-sm text-danger">403</p>
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-noir">Akses Ditolak</h1>
        <p class="font-body text-body-md text-charcoal">
            Anda tidak memiliki izin untuk mengakses halaman ini. Silakan kembali ke halaman sebelumnya atau hubungi administrator.
        </p>
        <div class="pt-space-2 flex flex-wrap gap-space-3">
            <a href="{{ url()->previous() }}" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">
                Kembali
            </a>
            <a href="{{ route('home') }}" class="bg-white text-charcoal border border-silver px-space-4 py-space-2 font-label text-label-md hover:border-accent transition-colors duration-state-change">
                Beranda
            </a>
        </div>
    </div>
</section>
@endsection
