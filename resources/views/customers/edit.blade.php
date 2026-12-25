<x-layouts.app title="Edit Customer">
    <x-page-header title="Edit Customer" :backRoute="route('customers.index')" />

    <x-form.card :action="route('customers.update', $customer)" method="PUT" submit="Update Customer" :cancel="route('customers.index')">
        @include('customers._form')
    </x-form.card>
</x-layouts.app>
