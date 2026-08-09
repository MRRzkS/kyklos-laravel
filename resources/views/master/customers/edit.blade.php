@extends('layouts.app')

@section('title', 'Ubah Pelanggan')

@section('content')
    <form method="POST" action="{{ route('customers.update', $customer) }}">
        @csrf
        @method('PUT')
        @include('master.customers.form')
    </form>
@endsection
