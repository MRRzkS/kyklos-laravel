@extends('layouts.app')

@section('title', 'Ubah Barang')

@section('content')
    <form method="POST" action="{{ route('items.update', $item) }}">
        @csrf
        @method('PUT')
        @include('master.items.form')
    </form>
@endsection
