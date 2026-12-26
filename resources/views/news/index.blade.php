@extends('layouts.app')

@section('title', 'Berita & Pengumuman')

@section('content')
<!-- Page Header -->
<section class="bg-ash border-b border-silver py-space-12">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8 flex flex-col gap-space-3">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-noir">BERITA &amp; PENGUMUMAN</h1>
        <p class="font-body text-body-lg text-slate max-w-2xl">
            Informasi terkini seputar kegiatan kampus dan pengumuman resmi
        </p>
    </div>
</section>

<!-- News Grid -->
<section class="py-space-12 bg-white">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-6 items-stretch">
            @forelse($news as $newsItem)
            <a href="{{ route('news.show', $newsItem->slug) }}" class="h-full group bg-white border border-silver rounded-none flex flex-col hover:border-accent transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent">
                <div class="aspect-video w-full bg-ash overflow-hidden border-b border-silver">
                    @if($newsItem->image_path)
                    <img src="{{ $newsItem->image_path }}" alt="{{ $newsItem->title }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="p-space-6 flex flex-col gap-space-3 flex-1">
                    <div class="flex items-center gap-space-2">
                        <p class="font-body text-body-sm text-slate">{{ $newsItem->published_date->format('d F Y') }}</p>
                        <span class="text-slate">|</span>
                        <p class="font-body text-body-sm text-slate">{{ $newsItem->category }}</p>
                    </div>
                    <h3 class="font-title text-title-lg text-noir group-hover:text-accent transition-colors duration-link-hover line-clamp-2">
                        {{ $newsItem->title }}
                    </h3>
                    @if($newsItem->excerpt)
                    <p class="font-body text-body-sm text-slate line-clamp-3">
                        {{ $newsItem->excerpt }}
                    </p>
                    @endif
                </div>
            </a>
            @empty
            <div class="col-span-3 py-space-16 text-center">
                <p class="font-body text-body-lg text-slate">Belum ada berita tersedia.</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($news->hasPages())
        <div class="mt-space-12 flex items-center justify-center">
            <nav aria-label="Navigasi halaman berita" class="flex items-center gap-space-2">
                @if ($news->onFirstPage())
                    <span class="px-space-3 py-space-1 bg-ash text-slate font-body text-body-sm tabular-nums cursor-not-allowed">Sebelumnya</span>
                @else
                    <a href="{{ $news->previousPageUrl() }}" class="px-space-3 py-space-1 bg-white text-charcoal border border-silver hover:border-accent font-body text-body-sm tabular-nums">Sebelumnya</a>
                @endif

                @foreach ($news->getUrlRange(1, $news->lastPage()) as $page => $url)
                    @if ($page == $news->currentPage())
                        <span aria-current="page" class="px-space-3 py-space-1 bg-accent text-on-accent font-body text-body-sm font-medium tabular-nums">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-space-3 py-space-1 bg-white text-charcoal border border-silver hover:border-accent font-body text-body-sm tabular-nums">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($news->hasMorePages())
                    <a href="{{ $news->nextPageUrl() }}" class="px-space-3 py-space-1 bg-white text-charcoal border border-silver hover:border-accent font-body text-body-sm tabular-nums">Berikutnya</a>
                @else
                    <span class="px-space-3 py-space-1 bg-ash text-slate font-body text-body-sm tabular-nums cursor-not-allowed">Berikutnya</span>
                @endif
            </nav>
        </div>
        @endif
    </div>
</section>
@endsection
