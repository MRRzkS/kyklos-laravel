@extends('layouts.app')

@section('title', 'Pembayaran ' . $payment->external_id)

@section('content')
    <div class="card">
        <div class="grid gap-4 sm:grid-cols-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Sales order</p>
                <p class="mt-1 text-slate-100">{{ $payment->salesOrder->so_no }}</p>
                <p class="text-xs text-slate-500">{{ $payment->salesOrder->customer->customer_name }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Nominal</p>
                <p class="mt-1 text-slate-100">{{ \App\Support\Money::rupiah($payment->amount) }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Kanal</p>
                <p class="mt-1 text-slate-100">{{ $payment->channelLabel() }}</p>
                @if ($payment->channelCodeLabel())
                    <p class="text-xs text-slate-500">{{ $payment->channelCodeLabel() }}</p>
                @endif
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Status</p>
                <p class="mt-1">@include('partials.payment-status-badge', ['payment' => $payment])</p>
            </div>
        </div>
    </div>

    <div class="card">
        <p class="mb-3 font-medium text-white">Cara membayar</p>

        @if ($payment->virtual_account_number)
            <p class="text-sm text-slate-400">Transfer ke nomor virtual account berikut:</p>
            <p class="mt-2 font-mono text-2xl text-white">{{ $payment->virtual_account_number }}</p>
            <p class="mt-2 text-xs text-slate-500">
                Nomor ini hanya menerima nominal di atas satu kali.
            </p>
        @elseif ($payment->checkout_url)
            <p class="text-sm text-slate-400">Pembayaran diselesaikan di halaman Xendit:</p>
            <a href="{{ $payment->checkout_url }}" target="_blank" rel="noopener" class="btn btn-primary mt-3">
                Buka halaman pembayaran
            </a>
        @else
            <p class="text-sm text-slate-500">
                Kanal ini menagih langsung di aplikasi pembayar, jadi tidak ada tautan yang perlu dibuka.
            </p>
        @endif
    </div>

    <div class="card">
        <dl class="grid gap-4 sm:grid-cols-3 text-sm">
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-500">Reference ID</dt>
                <dd class="mt-1 font-mono text-xs text-slate-200">{{ $payment->external_id }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-500">ID Xendit</dt>
                <dd class="mt-1 font-mono text-xs text-slate-200">{{ $payment->xendit_reference ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-slate-500">Kedaluwarsa</dt>
                <dd class="mt-1 text-slate-200">{{ $payment->expires_at?->format('d M Y H:i') ?? '—' }}</dd>
            </div>
        </dl>

        @if ($payment->description)
            <p class="mt-4 text-sm text-slate-400">{{ $payment->description }}</p>
        @endif

        <div class="mt-4 flex gap-2">
            <a href="{{ route('payments.index') }}" class="btn btn-ghost">Kembali</a>
            @can('payment.manage')
                <form method="POST" action="{{ route('payments.refresh', $payment) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Perbarui status dari Xendit</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="card">
        <details>
            <summary class="cursor-pointer font-medium text-white">Response mentah dari Xendit</summary>
            <pre class="mt-3 overflow-x-auto rounded-lg bg-slate-950 p-4 text-xs text-slate-300">{{ json_encode($payment->gateway_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        </details>
    </div>
@endsection
