@if (session('success'))
    <div class="rounded-lg border border-emerald-900 bg-emerald-950/60 px-4 py-3 text-sm text-emerald-300">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="rounded-lg border border-rose-900 bg-rose-950/60 px-4 py-3 text-sm text-rose-300">
        {{ session('error') }}
    </div>
@endif
