<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') &middot; Kyklos</title>
    @include('partials.theme')
</head>
<body class="flex h-full items-center justify-center bg-slate-950 px-4 text-slate-200 antialiased">
    <main class="w-full max-w-sm">
        @yield('content')
    </main>
</body>
</html>
