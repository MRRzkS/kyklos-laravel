@extends('layouts.app')

@section('title', 'Buat Purchase Order')

@section('content')
    <form method="POST" action="{{ route('purchase-orders.store') }}">
        @csrf
        @include('purchasing.orders.form')
    </form>
@endsection
