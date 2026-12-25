<x-layouts.app title="Categories">
    <x-page-header title="Categories" :createRoute="route('categories.create')" createLabel="Add Category" />

    <x-table :isEmpty="$categories->isEmpty()" empty="No categories yet.">
        <x-slot:head>
            <th class="px-6 py-3">Category</th>
            <th class="px-6 py-3">Description</th>
            <th class="px-6 py-3">Products</th>
            <th class="px-6 py-3 text-right">Actions</th>
        </x-slot:head>

        @foreach ($categories as $category)
            <tr class="hover:bg-brand-50/40">
                <td class="px-6 py-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ $category->image_url }}" alt="" class="size-12 rounded-lg border border-slate-200 object-cover">
                        <span class="font-medium text-ink">{{ $category->name }}</span>
                    </div>
                </td>
                <td class="px-6 py-3 text-slate-600">{{ $category->description ?: '—' }}</td>
                <td class="px-6 py-3">{{ $category->products_count }}</td>
                <td class="px-6 py-3">
                    <x-row-actions :editRoute="route('categories.edit', $category)"
                                   :deleteRoute="route('categories.destroy', $category)"
                                   confirm="Delete this category?" />
                </td>
            </tr>
        @endforeach
    </x-table>

    <div class="mt-6">{{ $categories->links() }}</div>
</x-layouts.app>
