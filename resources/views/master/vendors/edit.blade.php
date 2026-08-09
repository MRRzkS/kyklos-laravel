@extends('layouts.app')

@section('title', 'Ubah Vendor')

@section('content')
    <form method="POST" action="{{ route('vendors.update', $vendor) }}">
        @csrf
        @method('PUT')
        @include('master.vendors.form')
    </form>
@endsection
