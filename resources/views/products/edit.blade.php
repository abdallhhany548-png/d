<x-layouts.app title="Edit Product">
    <x-page-header title="Edit Product" :backRoute="route('products.index')" />

    <x-form.card :action="route('products.update', $product)" method="PUT" submit="Update Product" :cancel="route('products.index')">
        @include('products._form')
    </x-form.card>
</x-layouts.app>
