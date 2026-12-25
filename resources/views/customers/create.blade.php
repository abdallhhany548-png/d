<x-layouts.app title="Add Customer">
    <x-page-header title="Add Customer" :backRoute="route('customers.index')" />

    <x-form.card :action="route('customers.store')" submit="Create Customer" :cancel="route('customers.index')">
        @include('customers._form')
    </x-form.card>
</x-layouts.app>
