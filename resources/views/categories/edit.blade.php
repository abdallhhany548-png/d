<x-layouts.app title="Edit Category">
    <x-page-header title="Edit Category" :backRoute="route('categories.index')" />

    <x-form.card :action="route('categories.update', $category)" method="PUT" submit="Update Category" :cancel="route('categories.index')">
        @include('categories._form')
    </x-form.card>
</x-layouts.app>
