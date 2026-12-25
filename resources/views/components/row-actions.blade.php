@props(['editRoute', 'deleteRoute', 'viewRoute' => null, 'confirm' => 'Are you sure you want to delete this record?'])
<div class="flex items-center justify-end gap-3">
    @if ($viewRoute)
        <a href="{{ $viewRoute }}" class="font-medium text-slate-600 hover:text-ink">View</a>
    @endif

    <a href="{{ $editRoute }}" class="font-medium text-brand-600 hover:text-brand-800">Edit</a>

    <form action="{{ $deleteRoute }}" method="POST" onsubmit="return confirm(@js($confirm))">
        @csrf
        @method('DELETE')
        <button type="submit" class="font-medium text-red-600 hover:text-red-800">Delete</button>
    </form>
</div>
