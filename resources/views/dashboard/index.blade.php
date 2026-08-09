@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @can('item.view')
            <div class="card">
                <p class="text-xs uppercase tracking-wide text-slate-500">Barang aktif</p>
                <p class="mt-2 text-2xl font-semibold text-white">{{ $itemCount }}</p>
            </div>
        @endcan

        @can('vendor.view')
            <div class="card">
                <p class="text-xs uppercase tracking-wide text-slate-500">Vendor terdaftar</p>
                <p class="mt-2 text-2xl font-semibold text-white">{{ $vendorCount }}</p>
            </div>
        @endcan

        @can('customer.view')
            <div class="card">
                <p class="text-xs uppercase tracking-wide text-slate-500">Pelanggan terdaftar</p>
                <p class="mt-2 text-2xl font-semibold text-white">{{ $customerCount }}</p>
            </div>
        @endcan

        @can('purchase-order.view')
            <div class="card">
                <p class="text-xs uppercase tracking-wide text-slate-500">Pembelian bulan ini</p>
                <p class="mt-2 text-2xl font-semibold text-white">{{ \App\Support\Money::rupiah($purchaseTotalThisMonth) }}</p>
            </div>
        @endcan

        @can('sales-order.view')
            <div class="card">
                <p class="text-xs uppercase tracking-wide text-slate-500">Penjualan bulan ini</p>
                <p class="mt-2 text-2xl font-semibold text-white">{{ \App\Support\Money::rupiah($salesTotalThisMonth) }}</p>
            </div>
        @endcan
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        @can('purchase-order.view')
            <div class="card">
                <p class="mb-3 font-medium text-white">Purchase order terbaru</p>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Vendor</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestPurchaseOrders as $purchaseOrder)
                            <tr>
                                <td>{{ $purchaseOrder->po_no }}</td>
                                <td>{{ $purchaseOrder->vendor->vendor_name }}</td>
                                <td class="text-right">{{ \App\Support\Money::rupiah($purchaseOrder->grand_total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-slate-500">Belum ada purchase order.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endcan

        @can('sales-order.view')
            <div class="card">
                <p class="mb-3 font-medium text-white">Sales order terbaru</p>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nomor</th>
                            <th>Pelanggan</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestSalesOrders as $salesOrder)
                            <tr>
                                <td>{{ $salesOrder->so_no }}</td>
                                <td>{{ $salesOrder->customer->customer_name }}</td>
                                <td class="text-right">{{ \App\Support\Money::rupiah($salesOrder->grand_total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-slate-500">Belum ada sales order.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endcan
    </div>
@endsection
