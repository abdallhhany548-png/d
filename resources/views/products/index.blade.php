<x-layouts.app title="Products">
    <x-page-header title="Products" :createRoute="route('products.create')" createLabel="Add Product" />

    <x-table :isEmpty="$products->isEmpty()" empty="No products yet.">
        <x-slot:head>
            <th class="px-6 py-3">Product</th>
            <th class="px-6 py-3">Category</th>
            <th class="px-6 py-3">Price</th>
            <th class="px-6 py-3 text-right">Actions</th>
        </x-slot:head>

        @foreach ($products as $product)
            <tr class="hover:bg-brand-50/40">
                <td class="px-6 py-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ $product->image_url }}" alt="" class="size-12 rounded-lg border border-slate-200 object-cover">
                        <a href="{{ route('shop.show', $product) }}" class="font-medium text-ink hover:text-brand-600">{{ $product->name }}</a>
                    </div>
                </td>
                <td class="px-6 py-3 text-slate-600">{{ $product->category?->name ?? '—' }}</td>
                <td class="px-6 py-3 font-medium"><x-price :value="$product->price" /></td>
                <td class="px-6 py-3">
                    <x-row-actions :editRoute="route('products.edit', $product)"
                                   :deleteRoute="route('products.destroy', $product)"
                                   confirm="Delete this product?" />
                </td>
            </tr>
        @endforeach
    </x-table>

    <div class="mt-6">{{ $products->links() }}</div>
</x-layouts.app>
