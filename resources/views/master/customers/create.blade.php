@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')
    <form method="POST" action="{{ route('customers.store') }}">
        @csrf
        @include('master.customers.form')
    </form>
@endsection
