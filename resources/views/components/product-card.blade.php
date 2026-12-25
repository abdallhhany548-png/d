@props(['product'])
<a href="{{ route('shop.show', $product) }}"
   class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:border-brand-200 hover:shadow-md">
    <div class="aspect-square overflow-hidden bg-brand-50">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy"
             class="size-full object-cover transition duration-300 group-hover:scale-105">
    </div>
    <div class="flex flex-1 flex-col gap-1 p-4">
        <span class="text-xs font-medium text-brand-600">{{ $product->category?->name }}</span>
        <h3 class="font-semibold leading-snug text-ink">{{ $product->name }}</h3>
        <x-price :value="$product->price" class="mt-auto pt-2 text-lg font-bold text-ink" />
    </div>
</a>
