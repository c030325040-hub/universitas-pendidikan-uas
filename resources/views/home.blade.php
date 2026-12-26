@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="bg-ash border-b border-silver py-space-16 md:py-space-24">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8">
        <div class="max-w-3xl flex flex-col items-start gap-space-6">
            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-noir text-balance">
                {{ $homeContents['hero_title']->title ?? 'PORTAL AKADEMIK UNIVERSITAS PENDIDIKAN' }}
            </h1>
            <p class="font-body text-body-lg text-slate max-w-[600px] text-pretty">
                {{ $homeContents['hero_title']->content ?? 'Platform terpadu untuk akses materi perkuliahan, berita kampus, dan informasi akademik mahasiswa & dosen.' }}
            </p>
            <div class="pt-space-2">
                <a href="{{ route('teaching-materials.index') }}" class="inline-flex items-center gap-space-2 bg-accent text-on-accent px-space-6 py-space-3 rounded-none font-body text-body-md hover:bg-accent-hover transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent focus-visible:outline-offset-2">
                    <span>Jelajahi Repositori</span>
                    <span class="material-symbols-outlined inline-flex items-center justify-center" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Ringkasan Program Studi -->
<section class="py-space-12 md:py-space-16 bg-white">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8">
        <h2 class="font-headline text-headline-md text-noir mb-space-8">Program Studi</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-space-6 items-stretch">
            @foreach($studyPrograms as $program)
            <div class="h-full bg-white border border-silver p-space-6 rounded-none flex flex-col justify-between gap-space-4 hover:border-accent transition-colors duration-state-change ease-state-change cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent">
                <header>
                    <h3 class="font-title text-title-lg text-noir">{{ $program->name }}</h3>
                </header>
                <div class="flex flex-col gap-space-1">
                    <p class="font-body text-body-sm text-slate tabular-nums">{{ $program->level }} | {{ $program->total_semesters }} Semester</p>
                    <p class="font-body text-body-sm text-slate tabular-nums">{{ $program->total_courses }} Mata Kuliah</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Sambutan Pimpinan Universitas -->
<section class="py-space-12 md:py-space-16 bg-accent-light border-y border-silver">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8">
        <h2 class="font-label text-label-sm uppercase tracking-wider text-charcoal mb-space-6 border-b border-silver pb-space-3">
            {{ $homeContents['rector_greeting']->title ?? 'SAMBUTAN REKTOR' }}
        </h2>
        <div class="flex flex-col md:flex-row items-start gap-space-8">
            @if(isset($homeContents['rector_greeting']) && $homeContents['rector_greeting']->image_url)
            <img src="{{ $homeContents['rector_greeting']->image_url }}" alt="Foto resmi Rektor Universitas Pendidikan" class="w-[120px] h-[120px] md:w-[160px] md:h-[160px] object-cover rounded-sm border-2 border-silver shrink-0">
            @endif
            <div class="flex flex-col gap-space-4 max-w-[640px]">
                <blockquote class="font-body text-body-lg italic text-charcoal text-pretty">
                    "{{ $homeContents['rector_greeting']->content ?? '' }}"
                </blockquote>
                <div>
                    <p class="font-body text-body-md font-semibold text-noir">{{ $homeContents['rector_name']->title ?? 'Prof. Dr. Ahmad Syarif, M.T.' }}</p>
                    <p class="font-body text-body-sm text-slate">{{ $homeContents['rector_name']->content ?? 'Rektor Universitas Pendidikan' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cuplikan Repositori Perangkat Ajar -->
<section class="py-space-12 md:py-space-16 bg-white">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8">
        <div class="flex flex-wrap items-baseline justify-between gap-space-4 mb-space-8">
            <h2 class="font-headline text-headline-md text-noir">Repositori Perangkat Ajar</h2>
            <a href="{{ route('teaching-materials.index') }}" class="inline-flex items-center gap-space-1 font-body text-body-md font-semibold text-accent-hover hover:text-noir underline underline-offset-4 transition-colors duration-link-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent">
                <span>Lihat Semua</span>
                <span class="material-symbols-outlined inline-flex items-center justify-center" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="w-full border border-silver bg-white overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-ash border-b-2 border-charcoal">
                    <tr>
                        <th scope="col" class="p-space-4 font-label text-label-sm text-noir uppercase tracking-wider">Kode MK</th>
                        <th scope="col" class="p-space-4 font-label text-label-sm text-noir uppercase tracking-wider">Nama Mata Kuliah</th>
                        <th scope="col" class="p-space-4 font-label text-label-sm text-noir uppercase tracking-wider">Jenjang</th>
                        <th scope="col" class="p-space-4 font-label text-label-sm text-noir uppercase tracking-wider">Dosen</th>
                        <th scope="col" class="p-space-4 font-label text-label-sm text-noir uppercase tracking-wider text-right">Unduh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-silver">
                    @foreach($teachingMaterials as $material)
                    <tr class="hover:bg-accent-light transition-colors duration-link-hover">
                        <td class="p-space-4 font-mono text-mono-sm text-noir">{{ $material->course_code }}</td>
                        <td class="p-space-4 font-body text-body-md text-noir">{{ $material->course_name }}</td>
                        <td class="p-space-4 font-body text-body-md text-noir">{{ $material->level }}</td>
                        <td class="p-space-4 font-body text-body-md text-charcoal">{{ $material->lecturer }}</td>
                        <td class="p-space-4 text-right">
                            <a href="{{ route('teaching-materials.download', $material->id) }}" aria-label="Unduh materi {{ $material->course_name }}" class="inline-flex items-center gap-space-1 bg-white text-accent-hover border border-charcoal px-space-3 py-space-1 font-label text-label-sm uppercase hover:bg-accent hover:text-on-accent transition-colors duration-link-hover">
                                <span class="material-symbols-outlined inline-flex items-center justify-center" style="font-size: 16px;" aria-hidden="true">download</span>
                                <span>Unduh</span>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Berita & Pengumuman -->
<section class="py-space-12 md:py-space-16 bg-white border-t border-silver">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8">
        <h2 class="font-headline text-headline-md text-noir mb-space-8">Berita &amp; Pengumuman</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-6 items-stretch">
            @foreach($news as $newsItem)
            <a href="{{ route('news.show', $newsItem->slug) }}" class="h-full group bg-white border border-silver rounded-none flex flex-col hover:border-accent transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent">
                <div class="aspect-video w-full bg-ash overflow-hidden border-b border-silver">
                    @if($newsItem->image_url)
                    <img src="{{ $newsItem->image_url }}" alt="{{ $newsItem->title }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="p-space-6 flex flex-col gap-space-3 flex-1">
                    <p class="font-body text-body-sm text-slate">{{ $newsItem->published_date->format('d F Y') }}</p>
                    <h3 class="font-title text-title-lg text-noir group-hover:text-accent transition-colors duration-link-hover line-clamp-2">
                        {{ $newsItem->title }}
                    </h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Fasilitas -->
<section id="fasilitas" class="py-space-12 md:py-space-16 bg-ash border-t border-silver">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8">
        <h2 class="font-headline text-headline-md text-noir mb-space-8">Fasilitas</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-space-6 items-stretch">
            @foreach($facilities as $facility)
            <article class="h-full bg-white border border-silver p-space-6 rounded-none flex flex-col gap-space-2">
                <header>
                    <h3 class="font-title text-title-lg text-noir">{{ $facility->name }}</h3>
                </header>
                <div>
                    <p class="font-body text-body-md text-slate tabular-nums">{{ $facility->description }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
