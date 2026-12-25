<x-layouts.app title="Customers">
    <x-page-header title="Customers" :createRoute="route('customers.create')" createLabel="Add Customer" />

    <x-table :isEmpty="$customers->isEmpty()" empty="No customers yet.">
        <x-slot:head>
            <th class="px-6 py-3">Name</th>
            <th class="px-6 py-3">Email</th>
            <th class="px-6 py-3">Phone</th>
            <th class="px-6 py-3">Orders</th>
            <th class="px-6 py-3 text-right">Actions</th>
        </x-slot:head>

        @foreach ($customers as $customer)
            <tr class="hover:bg-brand-50/40">
                <td class="px-6 py-4 font-medium text-ink">{{ $customer->name }}</td>
                <td class="px-6 py-4">{{ $customer->email }}</td>
                <td class="px-6 py-4">{{ $customer->phone }}</td>
                <td class="px-6 py-4">{{ $customer->orders_count }}</td>
                <td class="px-6 py-4">
                    <x-row-actions :editRoute="route('customers.edit', $customer)"
                                   :deleteRoute="route('customers.destroy', $customer)"
                                   confirm="Delete this customer?" />
                </td>
            </tr>
        @endforeach
    </x-table>

    <div class="mt-6">{{ $customers->links() }}</div>
</x-layouts.app>
