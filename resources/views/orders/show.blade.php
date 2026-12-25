<x-layouts.app :title="'Order #' . $order->id">
    <x-page-header :title="'Order #' . $order->id" :subtitle="'Placed ' . $order->created_at->format('d M Y, H:i')" :backRoute="route('orders.index')" />

    <div class="mb-6 grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm md:col-span-2">
            <p class="text-sm text-slate-500">Customer</p>
            <p class="mt-1 text-lg font-semibold">{{ $order->customer?->name ?? '—' }}</p>
            @if ($order->customer)
                <p class="text-sm text-slate-600">{{ $order->customer->email }} &middot; {{ $order->customer->phone }}</p>
                @if ($order->customer->address)
                    <p class="text-sm text-slate-600">{{ $order->customer->address }}</p>
                @endif
            @endif

            @if ($order->notes)
                <p class="mt-4 text-sm text-slate-500">Notes</p>
                <p class="text-sm text-slate-700">{{ $order->notes }}</p>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Status</p>
            <div class="mt-1"><x-badge :status="$order->status" /></div>

            <p class="mt-4 text-sm text-slate-500">Total</p>
            <x-price :value="$order->total" class="text-2xl font-bold" />
        </div>
    </div>

    <x-table>
        <x-slot:head>
            <th class="px-6 py-3">Product</th>
            <th class="px-6 py-3 text-right">Unit price</th>
            <th class="px-6 py-3 text-right">Qty</th>
            <th class="px-6 py-3 text-right">Subtotal</th>
        </x-slot:head>

        @foreach ($order->products as $product)
            <tr>
                <td class="px-6 py-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ $product->image_url }}" alt="" class="size-12 rounded-lg border border-slate-200 object-cover">
                        <a href="{{ route('shop.show', $product) }}" class="font-medium text-ink hover:text-brand-600">{{ $product->name }}</a>
                    </div>
                </td>
                <td class="px-6 py-3 text-right"><x-price :value="$product->pivot->unit_price" /></td>
                <td class="px-6 py-3 text-right">{{ $product->pivot->quantity }}</td>
                <td class="px-6 py-3 text-right font-medium"><x-price :value="$product->pivot->unit_price * $product->pivot->quantity" /></td>
            </tr>
        @endforeach

        <tr class="bg-brand-50/50">
            <td colspan="3" class="px-6 py-3 text-right font-semibold">Total</td>
            <td class="px-6 py-3 text-right text-base font-bold"><x-price :value="$order->total" /></td>
        </tr>
    </x-table>

    <div class="mt-6 flex items-center gap-4">
        <a href="{{ route('orders.edit', $order) }}"
           class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">Edit order</a>

        <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Delete this order?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800">Delete</button>
        </form>
    </div>
</x-layouts.app>
