<x-layouts.app title="New Order">
    <x-page-header title="New Order" :backRoute="route('orders.index')" />

    <x-form.card :action="route('orders.store')" submit="Create Order" :cancel="route('orders.index')" wide>
        @include('orders._form')
    </x-form.card>
</x-layouts.app>
