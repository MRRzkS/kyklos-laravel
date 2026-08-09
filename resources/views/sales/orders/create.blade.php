@extends('layouts.app')

@section('title', 'Buat Sales Order')

@section('content')
    <form method="POST" action="{{ route('sales-orders.store') }}">
        @csrf
        @include('sales.orders.form')
    </form>
@endsection
