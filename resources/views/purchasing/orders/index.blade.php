@extends('layouts.app')

@section('title', 'Purchase Order')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('purchase-orders.index') }}" class="flex gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari nomor PO" class="input w-72">
            <button type="submit" class="btn btn-ghost">Cari</button>
        </form>

        @can('purchase-order.manage')
            <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary">Buat Purchase Order</a>
        @endcan
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nomor PO</th>
                    <th>Vendor</th>
                    <th>Tanggal</th>
                    <th class="text-right">Grand Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($purchaseOrders as $purchaseOrder)
                    <tr>
                        <td class="font-mono text-xs">{{ $purchaseOrder->po_no }}</td>
                        <td>{{ $purchaseOrder->vendor->vendor_name }}</td>
                        <td>{{ $purchaseOrder->order_date->format('d M Y') }}</td>
                        <td class="text-right">{{ \App\Support\Money::rupiah($purchaseOrder->grand_total) }}</td>
                        <td>@include('partials.status-badge', ['status' => $purchaseOrder->status])</td>
                        <td class="text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('purchase-orders.show', $purchaseOrder) }}" class="btn btn-ghost">Lihat</a>
                                @can('purchase-order.manage')
                                    <a href="{{ route('purchase-orders.edit', $purchaseOrder) }}" class="btn btn-ghost">Ubah</a>
                                    <form method="POST" action="{{ route('purchase-orders.destroy', $purchaseOrder) }}"
                                          onsubmit="return confirm('Arsipkan purchase order ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Arsipkan</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-slate-500">Belum ada purchase order yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $purchaseOrders->links() }}</div>
    </div>
@endsection
