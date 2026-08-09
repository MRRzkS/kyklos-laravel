@extends('layouts.app')

@section('title', 'Ubah Sales Order')

@section('content')
    <form method="POST" action="{{ route('sales-orders.update', $salesOrder) }}">
        @csrf
        @method('PUT')
        @include('sales.orders.form')
    </form>
@endsection
