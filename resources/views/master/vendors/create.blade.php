@extends('layouts.app')

@section('title', 'Tambah Vendor')

@section('content')
    <form method="POST" action="{{ route('vendors.store') }}">
        @csrf
        @include('master.vendors.form')
    </form>
@endsection
