@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
    <form method="POST" action="{{ route('items.store') }}">
        @csrf
        @include('master.items.form')
    </form>
@endsection
