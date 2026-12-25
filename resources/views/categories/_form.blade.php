@php $category ??= null; @endphp

<x-form.input name="name" label="Name" :value="$category?->name" required />
<x-form.textarea name="description" label="Description" rows="3" :value="$category?->description" />
<x-form.image label="Image" :current="$category?->image ? $category->image_url : null" :removable="filled($category?->image)" />
