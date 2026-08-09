@extends('layouts.app')

@section('title', 'Tambah Peran')

@section('content')
    <form method="POST" action="{{ route('roles.store') }}">
        @csrf
        @include('settings.roles.form')
    </form>
@endsection
