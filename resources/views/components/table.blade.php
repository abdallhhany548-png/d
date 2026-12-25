@props(['empty' => 'No records found.', 'isEmpty' => false])
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-brand-50/60 text-left text-xs font-semibold text-brand-800">
                <tr>{{ $head }}</tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if ($isEmpty)
        <p class="px-6 py-10 text-center text-slate-500">{{ $empty }}</p>
    @endif
</div>
