@extends('layouts.app')

@section('title', 'Purchase Order ' . $purchaseOrder->po_no)

@section('content')
    <div class="card">
        <div class="grid gap-4 sm:grid-cols-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Vendor</p>
                <p class="mt-1 text-slate-100">{{ $purchaseOrder->vendor->vendor_name }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Tanggal order</p>
                <p class="mt-1 text-slate-100">{{ $purchaseOrder->order_date->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Tanggal diharapkan</p>
                <p class="mt-1 text-slate-100">{{ $purchaseOrder->expected_date?->format('d M Y') ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Status</p>
                <p class="mt-1">@include('partials.status-badge', ['status' => $purchaseOrder->status])</p>
            </div>
        </div>

        @if ($purchaseOrder->description)
            <p class="mt-4 text-sm text-slate-400">{{ $purchaseOrder->description }}</p>
        @endif
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th class="text-right">Kuantitas</th>
                    <th class="text-right">Harga satuan</th>
                    <th class="text-right">Diskon</th>
                    <th class="text-right">Total baris</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchaseOrder->details as $detail)
                    <tr>
                        <td>{{ $detail->item->sku }} · {{ $detail->item->item_name }}</td>
                        <td class="text-right">{{ $detail->quantity }} {{ $detail->item->unit }}</td>
                        <td class="text-right">{{ \App\Support\Money::rupiah($detail->price) }}</td>
                        <td class="text-right">{{ (float) $detail->discount_percent }}%</td>
                        <td class="text-right">{{ \App\Support\Money::rupiah($detail->line_total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <dl class="mt-4 ml-auto w-full max-w-xs space-y-1 text-sm">
            <div class="flex justify-between">
                <dt class="text-slate-400">Subtotal</dt>
                <dd class="text-slate-100">{{ \App\Support\Money::rupiah($purchaseOrder->subtotal) }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-400">PPN {{ (int) $purchaseOrder->vat_percent }}%</dt>
                <dd class="text-slate-100">{{ \App\Support\Money::rupiah($purchaseOrder->vat_amount) }}</dd>
            </div>
            <div class="flex justify-between border-t border-slate-800 pt-1 font-medium">
                <dt class="text-slate-300">Grand total</dt>
                <dd class="text-white">{{ \App\Support\Money::rupiah($purchaseOrder->grand_total) }}</dd>
            </div>
        </dl>

        <div class="mt-4 flex gap-2">
            <a href="{{ route('purchase-orders.index') }}" class="btn btn-ghost">Kembali</a>
            @can('purchase-order.manage')
                <a href="{{ route('purchase-orders.edit', $purchaseOrder) }}" class="btn btn-primary">Ubah</a>
            @endcan
        </div>
    </div>
@endsection
