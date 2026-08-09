@extends('layouts.app')

@section('title', 'Sales Order')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('sales-orders.index') }}" class="flex gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari nomor SO" class="input w-72">
            <button type="submit" class="btn btn-ghost">Cari</button>
        </form>

        @can('sales-order.manage')
            <a href="{{ route('sales-orders.create') }}" class="btn btn-primary">Buat Sales Order</a>
        @endcan
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nomor SO</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th class="text-right">Grand Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($salesOrders as $salesOrder)
                    <tr>
                        <td class="font-mono text-xs">{{ $salesOrder->so_no }}</td>
                        <td>{{ $salesOrder->customer->customer_name }}</td>
                        <td>{{ $salesOrder->order_date->format('d M Y') }}</td>
                        <td class="text-right">{{ \App\Support\Money::rupiah($salesOrder->grand_total) }}</td>
                        <td>@include('partials.status-badge', ['status' => $salesOrder->status])</td>
                        <td class="text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('sales-orders.show', $salesOrder) }}" class="btn btn-ghost">Lihat</a>
                                @can('sales-order.manage')
                                    <a href="{{ route('sales-orders.edit', $salesOrder) }}" class="btn btn-ghost">Ubah</a>
                                    <form method="POST" action="{{ route('sales-orders.destroy', $salesOrder) }}"
                                          onsubmit="return confirm('Arsipkan sales order ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Arsipkan</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-slate-500">Belum ada sales order yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $salesOrders->links() }}</div>
    </div>
@endsection
