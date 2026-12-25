<x-layouts.app title="Dashboard">
    <x-page-header title="Dashboard" subtitle="How the shop is doing." />

    <div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-5">
        @php
            $tiles = [
                ['Orders',     $stats['orders'],     route('orders.index')],
                ['Products',   $stats['products'],   route('products.index')],
                ['Categories', $stats['categories'], route('categories.index')],
                ['Customers',  $stats['customers'],  route('customers.index')],
            ];
        @endphp

        @foreach ($tiles as [$label, $count, $url])
            <a href="{{ $url }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-brand-200">
                <p class="text-sm text-slate-500">{{ $label }}</p>
                <p class="mt-1 font-display text-3xl font-bold">{{ $count }}</p>
            </a>
        @endforeach

        <div class="col-span-2 rounded-xl bg-brand-700 p-5 text-white shadow-sm lg:col-span-1">
            <p class="text-sm text-brand-100">Revenue</p>
            <x-price :value="$stats['revenue']" class="mt-1 block font-display text-2xl font-bold" />
            <p class="mt-1 text-xs text-brand-200">Cancelled orders not counted</p>
        </div>
    </div>

    <div class="mb-3 flex items-center justify-between">
        <h2 class="font-display text-xl font-bold">Recent orders</h2>
        <a href="{{ route('orders.create') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-800">+ New order</a>
    </div>

    <x-table :isEmpty="$recentOrders->isEmpty()" empty="No orders yet.">
        <x-slot:head>
            <th class="px-6 py-3">Order</th>
            <th class="px-6 py-3">Customer</th>
            <th class="px-6 py-3">Status</th>
            <th class="px-6 py-3 text-right">Total</th>
        </x-slot:head>

        @foreach ($recentOrders as $order)
            <tr class="hover:bg-brand-50/40">
                <td class="px-6 py-4 font-medium">
                    <a href="{{ route('orders.show', $order) }}" class="text-brand-600 hover:text-brand-800">#{{ $order->id }}</a>
                </td>
                <td class="px-6 py-4">{{ $order->customer?->name ?? '—' }}</td>
                <td class="px-6 py-4"><x-badge :status="$order->status" /></td>
                <td class="px-6 py-4 text-right font-medium"><x-price :value="$order->total" /></td>
            </tr>
        @endforeach
    </x-table>
</x-layouts.app>
