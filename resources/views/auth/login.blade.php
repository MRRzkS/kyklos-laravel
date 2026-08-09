@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="card">
        <div class="mb-6">
            <p class="text-xl font-semibold text-white">Kyklos</p>
            <p class="text-sm text-slate-500">Masuk untuk melanjutkan.</p>
        </div>

        @include('partials.validation-summary')

        <form method="POST" action="{{ route('login') }}" class="mt-4 space-y-4">
            @csrf

            <div>
                <label for="email" class="label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="input" required autofocus autocomplete="username">
            </div>

            <div>
                <label for="password" class="label">Kata sandi</label>
                <input id="password" type="password" name="password"
                       class="input" required autocomplete="current-password">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-400">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-700 bg-slate-950">
                Ingat saya
            </label>

            <button type="submit" class="btn btn-primary w-full justify-center">Masuk</button>
        </form>
    </div>
@endsection
