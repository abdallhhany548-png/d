@props(['title', 'subtitle' => null, 'createRoute' => null, 'createLabel' => 'Add New', 'backRoute' => null])
<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="font-display text-3xl font-bold tracking-tight text-ink">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>

    @if ($createRoute)
        <a href="{{ $createRoute }}"
           class="inline-flex items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            + {{ $createLabel }}
        </a>
    @endif

    @if ($backRoute)
        <a href="{{ $backRoute }}" class="text-sm font-medium text-slate-500 hover:text-ink">&larr; Back</a>
    @endif
</div>
