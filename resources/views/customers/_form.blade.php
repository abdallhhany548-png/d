@php $customer ??= null; @endphp

<x-form.input name="name" label="Name" :value="$customer?->name" required />
<x-form.input name="email" label="Email" type="email" :value="$customer?->email" required />
<x-form.input name="phone" label="Phone" :value="$customer?->phone" required />
<x-form.input name="address" label="Address" :value="$customer?->address" />
