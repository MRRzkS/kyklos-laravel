@extends('layouts.app')

@section('title', 'Ubah Pengguna')

@section('content')
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')
        @include('settings.users.form')
    </form>
@endsection
