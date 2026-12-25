<x-layouts.app title="Orders">
    <x-page-header title="Orders" :createRoute="route('orders.create')" createLabel="New Order" />

    <x-table :isEmpty="$orders->isEmpty()" empty="No orders yet.">
        <x-slot:head>
            <th class="px-6 py-3">Order</th>
            <th class="px-6 py-3">Customer</th>
            <th class="px-6 py-3">Items</th>
            <th class="px-6 py-3">Status</th>
            <th class="px-6 py-3">Total</th>
            <th class="px-6 py-3">Placed</th>
            <th class="px-6 py-3 text-right">Actions</th>
        </x-slot:head>

        @foreach ($orders as $order)
            <tr class="hover:bg-brand-50/40">
                <td class="px-6 py-4 font-medium">
                    <a href="{{ route('orders.show', $order) }}" class="text-brand-600 hover:text-brand-800">#{{ $order->id }}</a>
                </td>
                <td class="px-6 py-4">{{ $order->customer?->name ?? '—' }}</td>
                <td class="px-6 py-4">{{ $order->products->sum('pivot.quantity') }}</td>
                <td class="px-6 py-4"><x-badge :status="$order->status" /></td>
                <td class="px-6 py-4 font-medium"><x-price :value="$order->total" /></td>
                <td class="px-6 py-4 text-slate-500">{{ $order->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4">
                    <x-row-actions :viewRoute="route('orders.show', $order)"
                                   :editRoute="route('orders.edit', $order)"
                                   :deleteRoute="route('orders.destroy', $order)"
                                   confirm="Delete this order?" />
                </td>
            </tr>
        @endforeach
    </x-table>

    <div class="mt-6">{{ $orders->links() }}</div>
</x-layouts.app>
