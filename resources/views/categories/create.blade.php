<x-layouts.app title="Add Category">
    <x-page-header title="Add Category" :backRoute="route('categories.index')" />

    <x-form.card :action="route('categories.store')" submit="Create Category" :cancel="route('categories.index')">
        @include('categories._form')
    </x-form.card>
</x-layouts.app>
