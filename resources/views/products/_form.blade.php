@php $product ??= null; @endphp

<x-form.input name="name" label="Name" :value="$product?->name" required />

<x-form.select name="category_id" label="Category" placeholder="-- Select category --"
               :options="$categories->pluck('name', 'id')"
               :selected="$product?->category_id" />

<x-form.input name="price" label="Price (EGP)" type="number" step="0.01" min="0" :value="$product?->price" required />
<x-form.textarea name="description" label="Description" :value="$product?->description" />
<x-form.image label="Product image" :current="$product?->image ? $product->image_url : null" :removable="filled($product?->image)" />
