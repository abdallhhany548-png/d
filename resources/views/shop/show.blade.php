<x-layouts.app :title="$product->name">
    <a href="{{ route('shop', ['category' => $product->category_id]) }}"
       class="mb-6 inline-block text-sm font-medium text-slate-500 hover:text-ink">&larr; Back to {{ $product->category?->name ?? 'shop' }}</a>

    <div class="grid gap-8 md:grid-cols-2">
        <div class="aspect-square overflow-hidden rounded-2xl border border-slate-200 bg-brand-50">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="size-full object-cover">
        </div>

        <div class="flex flex-col">
            @if ($product->category)
                <a href="{{ route('shop', ['category' => $product->category_id]) }}"
                   class="text-sm font-medium text-brand-600 hover:text-brand-800">{{ $product->category->name }}</a>
            @endif

            <h1 class="mt-1 font-display text-4xl font-bold tracking-tight">{{ $product->name }}</h1>

            <x-price :value="$product->price" class="mt-3 text-3xl font-bold" />

            <p class="mt-5 max-w-prose leading-relaxed text-slate-600">
                {{ $product->description ?: 'No description yet.' }}
            </p>

            <div class="mt-8">
                <a href="{{ route('products.edit', $product) }}"
                   class="inline-flex rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-brand-500">
                    Edit this product
                </a>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-14">
            <h2 class="mb-4 font-display text-2xl font-bold tracking-tight">More in {{ $product->category?->name }}</h2>
            <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-4">
                @foreach ($related as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.app>
