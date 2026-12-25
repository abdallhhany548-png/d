@php
    $order ??= null;
    $quantities ??= [];
    $statuses = collect(\App\Models\Order::STATUSES)->mapWithKeys(fn ($status) => [$status => ucfirst($status)]);
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <x-form.select name="customer_id" label="Customer" placeholder="-- Select customer --"
                   :options="$customers->pluck('name', 'id')"
                   :selected="$order?->customer_id" />

    <x-form.select name="status" label="Status" placeholder="-- Select status --"
                   :options="$statuses"
                   :selected="$order?->status ?? 'pending'" />
</div>

<div>
    <span class="mb-1 block text-sm font-medium text-slate-700">Products</span>
    <p class="mb-2 text-xs text-slate-500">
        Set a quantity for every product in the order and leave the rest at 0.
        @if ($order)
            Products already in this order keep the price they were ordered at.
        @endif
    </p>

    @if ($products->isEmpty())
        <p class="rounded-lg border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-500">
            There are no products yet. <a href="{{ route('products.create') }}" class="font-medium text-brand-600">Add one first.</a>
        </p>
    @else
        <div @class([
                'divide-y divide-slate-100 rounded-xl border bg-white',
                'border-slate-200' => ! $errors->has('quantities'),
                'border-red-400'   => $errors->has('quantities'),
            ])>
            @foreach ($products as $product)
                <div class="flex items-center gap-3 px-3 py-2.5">
                    <img src="{{ $product->image_url }}" alt="" class="size-12 shrink-0 rounded-lg border border-slate-200 object-cover">

                    <div class="min-w-0 flex-1">
                        <label for="qty-{{ $product->id }}" class="block truncate text-sm font-medium text-ink">{{ $product->name }}</label>
                        <p class="text-xs text-slate-500">
                            {{ $product->category?->name }} &middot; <x-price :value="$product->price" />
                        </p>
                    </div>

                    <input type="number" min="0" max="999" step="1"
                           name="quantities[{{ $product->id }}]" id="qty-{{ $product->id }}"
                           value="{{ old('quantities.' . $product->id, $quantities[$product->id] ?? 0) }}"
                           class="w-20 rounded-lg border border-slate-300 px-3 py-1.5 text-right text-sm shadow-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200">
                </div>
            @endforeach
        </div>
    @endif

    @error('quantities')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
    @error('quantities.*')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<x-form.textarea name="notes" label="Notes" rows="3" :value="$order?->notes" />
