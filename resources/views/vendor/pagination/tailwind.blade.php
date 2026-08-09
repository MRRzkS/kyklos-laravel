{{-- Replaces the framework's pagination markup so the compiled stylesheet
     covers every class this application actually renders. --}}
@if ($paginator->hasPages())
    <nav class="flex items-center justify-between text-sm">
        <p class="text-slate-500">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </p>

        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="btn btn-ghost opacity-40">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-ghost">Sebelumnya</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-ghost">Berikutnya</a>
            @else
                <span class="btn btn-ghost opacity-40">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
