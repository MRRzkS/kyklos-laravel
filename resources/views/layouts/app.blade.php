<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') &middot; Kyklos</title>
    @include('partials.theme')
</head>
<body class="h-full bg-slate-950 text-slate-200 antialiased">
    <div class="flex min-h-full">
        @include('partials.sidebar')

        <div class="flex min-w-0 flex-1 flex-col">
            @include('partials.topbar')

            <main class="flex-1 space-y-5 p-6">
                @include('partials.flash-message')
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
