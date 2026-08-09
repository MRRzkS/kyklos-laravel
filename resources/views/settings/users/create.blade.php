@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        @include('settings.users.form')
    </form>
@endsection
