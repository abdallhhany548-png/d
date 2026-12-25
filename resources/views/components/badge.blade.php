@props(['status'])
@php
    $styles = [
        'pending'   => 'bg-amber-100 text-amber-800',
        'paid'      => 'bg-sky-100 text-sky-800',
        'shipped'   => 'bg-violet-100 text-violet-800',
        'delivered' => 'bg-emerald-100 text-emerald-800',
        'cancelled' => 'bg-slate-200 text-slate-600',
    ];
@endphp
<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $styles[$status] ?? 'bg-slate-100 text-slate-700' }}">{{ ucfirst($status) }}</span>
