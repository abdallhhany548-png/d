@props(['title' => config('app.name')])
@php
    $manage = [
        ['dashboard',       'dashboard',    'Dashboard'],
        ['orders.index',    'orders.*',     'Orders'],
        ['products.index',  'products.*',   'Products'],
        ['categories.index','categories.*', 'Categories'],
        ['customers.index', 'customers.*',  'Customers'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|bricolage-grotesque:600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">

    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-3">
            <a href="{{ route('shop') }}" class="flex items-center gap-2.5">
                <svg viewBox="0 0 32 32" class="size-8" aria-hidden="true">
                    <rect width="32" height="32" rx="9" fill="#0e5f55"/>
                    <path d="M9 13h14l-1.4 11a2 2 0 0 1-2 1.7h-7.2a2 2 0 0 1-2-1.7z" fill="#ffffff"/>
                    <path d="M12.5 13v-1.5a3.5 3.5 0 0 1 7 0V13" fill="none" stroke="#f5b83d" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
                <span class="font-display text-xl font-extrabold tracking-tight text-brand-700">{{ config('app.name') }}</span>
            </a>

            <nav class="flex flex-wrap items-center gap-1 text-sm" aria-label="Main">
                <a href="{{ route('shop') }}"
                   @class([
                       'rounded-lg px-3 py-2 font-medium transition',
                       'bg-sun-300/60 text-brand-800' => request()->routeIs('shop', 'shop.*'),
                       'text-slate-600 hover:bg-slate-100' => ! request()->routeIs('shop', 'shop.*'),
                   ])>Shop</a>

                <span class="mx-2 hidden h-5 w-px bg-slate-200 sm:block" aria-hidden="true"></span>

                @foreach ($manage as [$route, $pattern, $label])
                    <a href="{{ route($route) }}"
                       @class([
                           'rounded-lg px-3 py-2 font-medium transition',
                           'bg-brand-50 text-brand-700' => request()->routeIs($pattern),
                           'text-slate-600 hover:bg-slate-100' => ! request()->routeIs($pattern),
                       ])>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-5 text-sm text-slate-500">
            {{ config('app.name') }} &middot; a small shop built with Laravel
        </div>
    </footer>
</body>
</html>
