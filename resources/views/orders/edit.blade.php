<x-layouts.app :title="'Edit Order #' . $order->id">
    <x-page-header :title="'Edit Order #' . $order->id" :backRoute="route('orders.show', $order)" />

    <x-form.card :action="route('orders.update', $order)" method="PUT" submit="Update Order" :cancel="route('orders.show', $order)" wide>
        @include('orders._form')
    </x-form.card>
</x-layouts.app>
