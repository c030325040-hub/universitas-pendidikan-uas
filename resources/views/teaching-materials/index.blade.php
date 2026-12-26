@extends('layouts.app')

@section('title', 'Repositori Perangkat Ajar')

@section('content')
<!-- Page Header -->
<section class="bg-ash border-b border-silver py-space-12">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8 flex flex-col gap-space-3">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-noir">REPOSITORI PERANGKAT AJAR</h1>
        <p class="font-body text-body-lg text-slate max-w-2xl">
            Akses materi perkuliahan resmi dari berbagai program studi
        </p>
    </div>
</section>

<!-- Filter & Tabel Metadata -->
<section class="py-space-12 bg-white">
    <div class="max-w-[1280px] mx-auto px-space-4 md:px-space-6 lg:px-space-8 flex flex-col gap-space-8">

        <!-- Filter & Search Bar -->
        <form method="GET" action="{{ route('teaching-materials.index') }}" class="bg-white border border-silver p-space-6 flex flex-col gap-space-4">
            <label class="flex flex-col gap-space-2">
                <span class="sr-only font-label text-label-md">Cari mata kuliah, dosen, atau kode</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-space-3 pointer-events-none inline-flex items-center justify-center w-5 h-5 text-slate" style="font-size: 20px;" aria-hidden="true">search</span>
                    <input id="repo-search" type="search" name="search" value="{{ request('search') }}" placeholder="Cari mata kuliah, dosen, atau kode..." class="w-full pl-10 pr-space-4 py-space-3 font-body text-body-md text-noir bg-white border border-silver rounded-none placeholder:text-slate focus:outline-none focus:border-accent focus:ring-0 transition-colors duration-state-change">
                </div>
            </label>

            <div class="flex flex-wrap items-center gap-space-4">
                <div class="flex items-center gap-space-2">
                    <label for="filter-jenjang" class="font-label text-label-md text-charcoal">Jenjang:</label>
                    <select id="filter-jenjang" name="level" class="min-w-[160px] px-space-4 py-space-2 pr-space-10 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
                        <option value="all" {{ request('level') == 'all' || !request('level') ? 'selected' : '' }}>Semua</option>
                        <option value="S1" {{ request('level') == 'S1' ? 'selected' : '' }}>S1</option>
                        <option value="D3" {{ request('level') == 'D3' ? 'selected' : '' }}>D3</option>
                    </select>
                </div>

                <div class="flex items-center gap-space-2">
                    <label for="filter-semester" class="font-label text-label-md text-charcoal">Semester:</label>
                    <select id="filter-semester" name="semester" class="min-w-[160px] px-space-4 py-space-2 pr-space-10 font-body text-body-sm text-noir bg-white border border-silver rounded-none focus:outline-none focus:border-accent focus:ring-0">
                        <option value="all" {{ request('semester') == 'all' || !request('semester') ? 'selected' : '' }}>Semua</option>
                        <option value="1" {{ request('semester') == '1' ? 'selected' : '' }}>1</option>
                        <option value="3" {{ request('semester') == '3' ? 'selected' : '' }}>3</option>
                        <option value="5" {{ request('semester') == '5' ? 'selected' : '' }}>5</option>
                        <option value="7" {{ request('semester') == '7' ? 'selected' : '' }}>7</option>
                    </select>
                </div>

                <button type="submit" class="bg-accent text-on-accent border border-accent px-space-4 py-space-2 rounded-none font-label text-label-md hover:bg-accent-hover transition-colors duration-state-change">
                    <span>Terapkan Filter</span>
                </button>

                <a href="{{ route('teaching-materials.index') }}" class="bg-white text-accent border border-silver px-space-4 py-space-2 rounded-none font-label text-label-md hover:border-accent hover:bg-accent-light transition-colors duration-state-change">
                    <span>Reset Filter</span>
                </a>
            </div>
        </form>

        <!-- Desktop Compact Archive Table -->
        <div class="hidden md:block w-full border border-silver bg-white overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-ash border-b-2 border-charcoal">
                    <tr>
                        <th scope="col" class="py-space-3 px-space-4 font-label text-label-sm text-charcoal uppercase tracking-wider">Kode MK</th>
                        <th scope="col" class="py-space-3 px-space-4 font-label text-label-sm text-charcoal uppercase tracking-wider">Nama Mata Kuliah</th>
                        <th scope="col" class="py-space-3 px-space-4 font-label text-label-sm text-charcoal uppercase tracking-wider">Jenjang</th>
                        <th scope="col" class="py-space-3 px-space-4 font-label text-label-sm text-charcoal uppercase tracking-wider">Semester</th>
                        <th scope="col" class="py-space-3 px-space-4 font-label text-label-sm text-charcoal uppercase tracking-wider">Dosen</th>
                        <th scope="col" class="py-space-3 px-space-4 font-label text-label-sm text-charcoal uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-silver">
                    @forelse($materials->items() as $material)
                    <tr class="hover:bg-accent-light transition-colors duration-link-hover">
                        <td class="py-space-2 px-space-4 font-mono text-mono-sm text-noir">{{ $material->course_code }}</td>
                        <td class="py-space-2 px-space-4 font-body text-body-sm text-noir">{{ $material->course_name }}</td>
                        <td class="py-space-2 px-space-4 font-body text-body-sm text-charcoal">{{ $material->level }}</td>
                        <td class="py-space-2 px-space-4 font-body text-body-sm text-charcoal tabular-nums">{{ $material->semester }}</td>
                        <td class="py-space-2 px-space-4 font-body text-body-sm text-charcoal">{{ $material->lecturer }}</td>
                        <td class="py-space-2 px-space-4 text-right">
                            <a href="{{ route('teaching-materials.download', $material->id) }}" aria-label="Unduh materi {{ $material->course_name }}" class="inline-flex items-center justify-center w-8 h-8 text-accent hover:bg-white border border-transparent hover:border-silver transition-colors">
                                <span class="material-symbols-outlined inline-flex items-center justify-center" style="font-size: 18px;">download</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-space-8 px-space-4 text-center font-body text-body-md text-slate">
                            Tidak ada materi ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Tight Stacked Archive List -->
        <div class="border border-silver divide-y divide-silver bg-white md:hidden" role="list" aria-label="Daftar arsip perangkat ajar">
            @forelse($materials->items() as $material)
            <div role="listitem" class="px-space-3 py-space-3 flex items-center justify-between gap-space-3 hover:bg-accent-light transition-colors duration-link-hover">
                <div class="min-w-0 flex flex-col gap-space-1">
                    <div class="flex items-center gap-space-2">
                        <span class="font-mono text-mono-sm text-accent">{{ $material->course_code }}</span>
                        <span class="font-body text-body-sm text-slate tabular-nums">{{ $material->level }} &middot; Sem {{ $material->semester }}</span>
                    </div>
                    <p class="font-body text-body-md text-noir">{{ $material->course_name }}</p>
                    <p class="font-body text-body-sm text-slate">{{ $material->lecturer }}</p>
                </div>
                <a href="{{ route('teaching-materials.download', $material->id) }}" aria-label="Unduh materi {{ $material->course_name }}" class="inline-flex items-center justify-center w-9 h-9 border border-silver text-accent bg-white hover:border-accent hover:bg-accent-light shrink-0 transition-colors">
                    <span class="material-symbols-outlined inline-flex items-center justify-center" style="font-size: 18px;" aria-hidden="true">download</span>
                </a>
            </div>
            @empty
            <div class="py-space-8 px-space-4 text-center font-body text-body-md text-slate">
                Tidak ada materi ditemukan.
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($materials->hasPages())
        <div class="flex items-center justify-between border-t border-silver pt-space-6">
            <p class="font-body text-body-sm text-slate tabular-nums">
                Menampilkan {{ $materials->firstItem() }} - {{ $materials->lastItem() }} dari {{ $materials->total() }} perangkat ajar
            </p>
            <nav aria-label="Navigasi halaman repositori" class="flex items-center gap-space-2">
                @if ($materials->onFirstPage())
                    <span class="px-space-3 py-space-1 bg-ash text-slate font-body text-body-sm tabular-nums cursor-not-allowed">Sebelumnya</span>
                @else
                    <a href="{{ $materials->previousPageUrl() }}" class="px-space-3 py-space-1 bg-white text-charcoal border border-silver hover:border-accent font-body text-body-sm tabular-nums">Sebelumnya</a>
                @endif

                @foreach ($materials->getUrlRange(1, $materials->lastPage()) as $page => $url)
                    @if ($page == $materials->currentPage())
                        <span aria-current="page" class="px-space-3 py-space-1 bg-accent text-on-accent font-body text-body-sm font-medium tabular-nums">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-space-3 py-space-1 bg-white text-charcoal border border-silver hover:border-accent font-body text-body-sm tabular-nums">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($materials->hasMorePages())
                    <a href="{{ $materials->nextPageUrl() }}" class="px-space-3 py-space-1 bg-white text-charcoal border border-silver hover:border-accent font-body text-body-sm tabular-nums">Berikutnya</a>
                @else
                    <span class="px-space-3 py-space-1 bg-ash text-slate font-body text-body-sm tabular-nums cursor-not-allowed">Berikutnya</span>
                @endif
            </nav>
        </div>
        @endif

    </div>
</section>
@endsection
