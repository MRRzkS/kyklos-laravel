@extends('layouts.app')

@section('title', 'Ubah Purchase Order')

@section('content')
    <form method="POST" action="{{ route('purchase-orders.update', $purchaseOrder) }}">
        @csrf
        @method('PUT')
        @include('purchasing.orders.form')
    </form>
@endsection
