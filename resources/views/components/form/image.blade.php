{{-- Image upload with live preview. $current: URL of the saved image, $removable: show the "remove" checkbox --}}
@props(['name' => 'image', 'label' => 'Image', 'current' => null, 'removable' => false])
<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>

    <div class="flex items-start gap-4">
        <img id="{{ $name }}-preview" src="{{ $current ?? asset('images/placeholder.svg') }}" alt=""
             class="size-24 shrink-0 rounded-xl border border-slate-200 bg-brand-50 object-cover">

        <div class="min-w-0 flex-1 space-y-2">
            <input type="file" name="{{ $name }}" id="{{ $name }}"
                   accept="image/png,image/jpeg,image/webp,image/gif"
                   onchange="const f = this.files[0]; if (f) document.getElementById('{{ $name }}-preview').src = URL.createObjectURL(f);"
                   class="block w-full text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-600 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-brand-700">
            <p class="text-xs text-slate-500">JPG, PNG, WebP or GIF, up to 2 MB.</p>

            @if ($removable)
                <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remove_{{ $name }}" value="1" class="rounded border-slate-300 text-brand-600">
                    Remove current image
                </label>
            @endif
        </div>
    </div>

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
