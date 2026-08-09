@extends('layouts.app')

@section('title', 'Vendor')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('vendors.index') }}" class="flex gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama vendor atau narahubung"
                   class="input w-72">
            <button type="submit" class="btn btn-ghost">Cari</button>
        </form>

        @can('vendor.manage')
            <a href="{{ route('vendors.create') }}" class="btn btn-primary">Tambah Vendor</a>
        @endcan
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Vendor</th>
                    <th>Narahubung</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vendors as $vendor)
                    <tr>
                        <td>{{ $vendor->vendor_name }}</td>
                        <td>{{ $vendor->contact_person ?: '—' }}</td>
                        <td>{{ $vendor->phone ?: '—' }}</td>
                        <td>{{ $vendor->email ?: '—' }}</td>
                        <td>@include('partials.status-badge', ['status' => $vendor->status])</td>
                        <td class="text-right">
                            @can('vendor.manage')
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-ghost">Ubah</a>
                                    <form method="POST" action="{{ route('vendors.destroy', $vendor) }}"
                                          onsubmit="return confirm('Arsipkan vendor ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Arsipkan</button>
                                    </form>
                                </div>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-slate-500">Belum ada vendor yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $vendors->links() }}</div>
    </div>
@endsection
