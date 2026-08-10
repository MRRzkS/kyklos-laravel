@php
    $badgeClasses = match (true) {
        $payment->isSettled() => 'border-emerald-900 bg-emerald-950 text-emerald-300',
        in_array($payment->payment_status, ['EXPIRED', 'FAILED', 'VOIDED', 'INACTIVE'], true)
            => 'border-rose-900 bg-rose-950 text-rose-300',
        default => 'border-amber-900 bg-amber-950 text-amber-300',
    };
@endphp

<span class="inline-block rounded-full border px-2.5 py-0.5 text-xs {{ $badgeClasses }}">
    {{ $payment->payment_status }}
</span>
