@extends('layouts.app')

@section('title', $newsItem->title)

@section('content')
<main role="main" class="flex-1 py-space-12 bg-white">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8">

        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="max-w-[720px] mx-auto mb-space-8 font-body text-body-sm text-slate flex flex-wrap items-center gap-space-2">
            <a href="{{ route('home') }}" class="hover:text-accent transition-colors duration-link-hover">Beranda</a>
            <span aria-hidden="true">&gt;</span>
            <a href="{{ route('news.index') }}" class="hover:text-accent transition-colors duration-link-hover">Berita</a>
            <span aria-hidden="true">&gt;</span>
            <span class="text-charcoal font-medium">{{ Str::limit($newsItem->title, 50) }}</span>
        </nav>

        <!-- Article Layout -->
        <article class="max-w-[720px] mx-auto">
            <header class="mb-space-8 border-b border-silver pb-space-6">
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-noir mb-space-4 text-balance">
                    {{ $newsItem->title }}
                </h1>
                <p class="font-body text-body-sm text-slate">
                    Dipublikasikan: {{ $newsItem->published_date->format('d F Y') }} | Kategori: {{ $newsItem->category }}
                </p>
            </header>

            @if($newsItem->image_path)
            <figure class="mb-space-8">
                <div class="aspect-video w-full bg-ash border border-silver overflow-hidden">
                    <img src="{{ $newsItem->image_path }}" alt="{{ $newsItem->title }}" class="w-full h-full object-cover">
                </div>
                @if($newsItem->excerpt)
                <figcaption class="mt-space-2 font-body text-body-sm text-slate">
                    {{ $newsItem->excerpt }}
                </figcaption>
                @endif
            </figure>
            @endif

            <div class="flex flex-col gap-space-6 font-body text-body-lg text-charcoal leading-relaxed prose prose-headings:font-headline prose-headings:text-noir prose-h2:text-headline-sm prose-h2:pt-space-2 prose-ul:list-disc prose-ul:pl-space-6 prose-ul:flex prose-ul:flex-col prose-ul:gap-space-3 prose-p:text-pretty max-w-none">
                {!! $newsItem->content !!}
            </div>

            <!-- Back Button -->
            <div class="mt-space-12 pt-space-8 border-t border-silver">
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-space-2 bg-white text-accent border border-silver px-space-6 py-space-3 rounded-none font-body text-body-md font-medium hover:border-accent hover:bg-accent-light transition-colors duration-state-change">
                    <span class="material-symbols-outlined inline-flex items-center justify-center" style="font-size: 18px;" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Berita</span>
                </a>
            </div>
        </article>

        <!-- Related News -->
        @if($relatedNews->count() > 0)
        <section class="max-w-[720px] mx-auto mt-space-16 pt-space-12 border-t border-silver">
            <h2 class="font-headline text-headline-sm text-noir mb-space-6">Berita Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-6">
                @foreach($relatedNews as $related)
                <a href="{{ route('news.show', $related->slug) }}" class="group bg-white border border-silver rounded-none flex flex-col hover:border-accent transition-colors duration-state-change">
                    <div class="aspect-video w-full bg-ash overflow-hidden border-b border-silver">
                        @if($related->image_path)
                        <img src="{{ $related->image_path }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-space-4 flex flex-col gap-space-2">
                        <p class="font-body text-body-sm text-slate">{{ $related->published_date->format('d F Y') }}</p>
                        <h3 class="font-title text-body-md text-noir group-hover:text-accent transition-colors duration-link-hover line-clamp-2">
                            {{ $related->title }}
                        </h3>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

    </div>
</main>
@endsection
