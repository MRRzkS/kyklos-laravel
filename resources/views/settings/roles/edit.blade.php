@extends('layouts.app')

@section('title', 'Ubah Peran')

@section('content')
    <form method="POST" action="{{ route('roles.update', $role) }}">
        @csrf
        @method('PUT')
        @include('settings.roles.form')
    </form>
@endsection
