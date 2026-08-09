@php
    $palette = [
        \App\Support\RecordStatus::ACTIVE => 'border-emerald-900 bg-emerald-950 text-emerald-300',
        \App\Support\RecordStatus::PARTIAL => 'border-amber-900 bg-amber-950 text-amber-300',
        \App\Support\RecordStatus::INACTIVE => 'border-slate-700 bg-slate-900 text-slate-400',
        \App\Support\RecordStatus::DELETED => 'border-rose-900 bg-rose-950 text-rose-300',
    ];
    $badgeClasses = $palette[(int) $status] ?? $palette[\App\Support\RecordStatus::INACTIVE];
@endphp

<span class="inline-block rounded-full border px-2.5 py-0.5 text-xs {{ $badgeClasses }}">
    {{ \App\Support\RecordStatus::label((int) $status) }}
</span>
