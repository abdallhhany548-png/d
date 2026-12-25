<x-layouts.app title="Shop">
    {{-- Hero --}}
    <section class="mb-8 overflow-hidden rounded-2xl bg-brand-700 text-white">
        <div class="grid items-center gap-8 p-6 sm:p-10 md:grid-cols-5">
            <div class="md:col-span-3">
                <h1 class="font-display text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">
                    Everyday things, well chosen.
                </h1>
                <p class="mt-3 max-w-md text-brand-100">
                    Home, fashion, tech and stationery picked for people who like things that just work.
                </p>

                <form action="{{ route('shop') }}" method="GET" class="mt-6 flex max-w-md gap-2">
                    @if ($categoryId)
                        <input type="hidden" name="category" value="{{ $categoryId }}">
                    @endif
                    <label for="q" class="sr-only">Search products</label>
                    <input type="search" name="q" id="q" value="{{ $term }}" placeholder="Search products"
                           class="min-w-0 flex-1 rounded-lg border-0 bg-white px-4 py-2.5 text-sm text-ink placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-sun-400">
                    <button type="submit"
                            class="rounded-lg bg-sun-400 px-5 py-2.5 text-sm font-bold text-brand-800 transition hover:bg-sun-300">
                        Search
                    </button>
                </form>
            </div>

            <div class="hidden grid-cols-2 gap-3 md:col-span-2 md:grid">
                @foreach ($categories->take(4) as $category)
                    <a href="{{ route('shop', ['category' => $category->id]) }}"
                       class="relative block aspect-square overflow-hidden rounded-xl bg-brand-600">
                        <img src="{{ $category->image_url }}" alt="" class="size-full object-cover">
                        <span class="absolute inset-x-0 bottom-0 bg-linear-to-t from-black/60 to-transparent px-3 pb-2 pt-6 text-sm font-semibold">
                            {{ $category->name }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Category filter --}}
    <nav class="mb-6 flex flex-wrap gap-2" aria-label="Categories">
        <a href="{{ route('shop', array_filter(['q' => $term])) }}"
           @class([
               'rounded-full border px-4 py-1.5 text-sm font-medium transition',
               'border-brand-600 bg-brand-600 text-white' => ! $categoryId,
               'border-slate-300 bg-white text-slate-700 hover:border-brand-500' => $categoryId,
           ])>All</a>

        @foreach ($categories as $category)
            <a href="{{ route('shop', array_filter(['category' => $category->id, 'q' => $term])) }}"
               @class([
                   'rounded-full border px-4 py-1.5 text-sm font-medium transition',
                   'border-brand-600 bg-brand-600 text-white' => (string) $categoryId === (string) $category->id,
                   'border-slate-300 bg-white text-slate-700 hover:border-brand-500' => (string) $categoryId !== (string) $category->id,
               ])>
                {{ $category->name }}
                <span class="opacity-60">{{ $category->products_count }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Products --}}
    @if ($products->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center text-slate-500">
            Nothing matches your search.
            <a href="{{ route('shop') }}" class="font-medium text-brand-600 hover:text-brand-800">Clear filters</a>
        </div>
    @else
        <div class="grid grid-cols-2 gap-4 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @endif

    <div class="mt-8">{{ $products->links() }}</div>
</x-layouts.app>
