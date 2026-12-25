<x-layouts.app title="Add Product">
    <x-page-header title="Add Product" :backRoute="route('products.index')" />

    <x-form.card :action="route('products.store')" submit="Create Product" :cancel="route('products.index')">
        @include('products._form')
    </x-form.card>
</x-layouts.app>
