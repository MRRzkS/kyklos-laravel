@extends('layouts.app')

@section('title', 'Pelanggan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('customers.index') }}" class="flex gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama pelanggan atau narahubung"
                   class="input w-72">
            <button type="submit" class="btn btn-ghost">Cari</button>
        </form>

        @can('customer.manage')
            <a href="{{ route('customers.create') }}" class="btn btn-primary">Tambah Pelanggan</a>
        @endcan
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Pelanggan</th>
                    <th>Narahubung</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $customer->customer_name }}</td>
                        <td>{{ $customer->contact_person ?: '—' }}</td>
                        <td>{{ $customer->phone ?: '—' }}</td>
                        <td>{{ $customer->email ?: '—' }}</td>
                        <td>@include('partials.status-badge', ['status' => $customer->status])</td>
                        <td class="text-right">
                            @can('customer.manage')
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-ghost">Ubah</a>
                                    <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                                          onsubmit="return confirm('Arsipkan pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Arsipkan</button>
                                    </form>
                                </div>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-slate-500">Belum ada pelanggan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $customers->links() }}</div>
    </div>
@endsection
