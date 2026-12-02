@props(['paginator'])

@if ($paginator->total() > 0)
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-5 py-3 text-sm">
        <span class="text-xs text-slate-500">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }} &middot; {{ $paginator->total() }} data
        </span>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="rounded-lg border border-slate-200 px-3 py-1.5 text-slate-300">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-slate-700 hover:bg-slate-50">Sebelumnya</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-slate-700 hover:bg-slate-50">Berikutnya</a>
            @else
                <span class="rounded-lg border border-slate-200 px-3 py-1.5 text-slate-300">Berikutnya</span>
            @endif
        </div>
    </div>
@endif
