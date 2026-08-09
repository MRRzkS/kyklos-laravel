<header class="flex items-center justify-between border-b border-slate-800 bg-slate-900/40 px-6 py-4">
    <h1 class="text-lg font-semibold text-white">@yield('title')</h1>

    <div class="flex items-center gap-4">
        <div class="text-right">
            <p class="text-sm text-slate-200">{{ auth()->user()->full_name }}</p>
            <p class="text-xs text-slate-500">{{ auth()->user()->role?->role_name ?? 'Tanpa peran' }}</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-ghost">Keluar</button>
        </form>
    </div>
</header>
