@if ($paginator->hasPages())
    <div class="flex flex-wrap items-center justify-between gap-space-3 border-t border-silver pt-space-4">
        <p class="font-body text-body-sm text-slate tabular-nums">
            Menampilkan {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>
        <nav aria-label="Navigasi halaman" class="flex items-center gap-space-2">
            @if ($paginator->onFirstPage())
                <span class="px-space-3 py-space-1 bg-ash text-slate font-body text-body-sm tabular-nums">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-space-3 py-space-1 bg-white text-charcoal border border-silver hover:border-accent font-body text-body-sm tabular-nums">Sebelumnya</a>
            @endif

            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span aria-current="page" class="px-space-3 py-space-1 bg-accent text-on-accent font-body text-body-sm font-medium tabular-nums">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="px-space-3 py-space-1 bg-white text-charcoal border border-silver hover:border-accent font-body text-body-sm tabular-nums">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-space-3 py-space-1 bg-white text-charcoal border border-silver hover:border-accent font-body text-body-sm tabular-nums">Berikutnya</a>
            @else
                <span class="px-space-3 py-space-1 bg-ash text-slate font-body text-body-sm tabular-nums">Berikutnya</span>
            @endif
        </nav>
    </div>
@endif
