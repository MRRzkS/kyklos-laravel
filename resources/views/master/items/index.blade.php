@extends('layouts.app')

@section('title', 'Barang')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('items.index') }}" class="flex gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari SKU atau nama barang"
                   class="input w-72">
            <button type="submit" class="btn btn-ghost">Cari</button>
        </form>

        @can('item.manage')
            <a href="{{ route('items.create') }}" class="btn btn-primary">Tambah Barang</a>
        @endcan
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th class="text-right">Harga Beli</th>
                    <th class="text-right">Harga Jual</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td class="font-mono text-xs">{{ $item->sku }}</td>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->unit }}</td>
                        <td class="text-right">{{ \App\Support\Money::rupiah($item->purchase_price) }}</td>
                        <td class="text-right">{{ \App\Support\Money::rupiah($item->selling_price) }}</td>
                        <td>@include('partials.status-badge', ['status' => $item->status])</td>
                        <td class="text-right">
                            @can('item.manage')
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('items.edit', $item) }}" class="btn btn-ghost">Ubah</a>
                                    <form method="POST" action="{{ route('items.destroy', $item) }}"
                                          onsubmit="return confirm('Arsipkan barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Arsipkan</button>
                                    </form>
                                </div>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-slate-500">Belum ada barang yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $items->links() }}</div>
    </div>
@endsection
