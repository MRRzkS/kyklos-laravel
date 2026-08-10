@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('payments.index') }}" class="flex gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari reference ID atau ID Xendit"
                   class="input w-72">
            <button type="submit" class="btn btn-ghost">Cari</button>
        </form>

        @can('payment.manage')
            <a href="{{ route('payments.create') }}" class="btn btn-primary">Buat Pembayaran</a>
        @endcan
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Reference ID</th>
                    <th>Sales Order</th>
                    <th>Kanal</th>
                    <th class="text-right">Nominal</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td class="font-mono text-xs">{{ $payment->external_id }}</td>
                        <td>{{ $payment->salesOrder->so_no }}</td>
                        <td>
                            {{ $payment->channelLabel() }}
                            @if ($payment->channelCodeLabel())
                                <span class="block text-xs text-slate-500">{{ $payment->channelCodeLabel() }}</span>
                            @endif
                        </td>
                        <td class="text-right">{{ \App\Support\Money::rupiah($payment->amount) }}</td>
                        <td>@include('partials.payment-status-badge', ['payment' => $payment])</td>
                        <td class="text-slate-400">{{ $payment->created_at->format('d M Y H:i') }}</td>
                        <td class="text-right">
                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-ghost">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-slate-500">Belum ada transaksi pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $payments->links() }}</div>
    </div>
@endsection
