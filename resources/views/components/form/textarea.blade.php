@props(['name', 'label', 'value' => null, 'rows' => 4])
<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
    <textarea name="{{ $name }}" id="{{ $name }}" rows="{{ $rows }}"
              {{ $attributes->class([
                  'block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
                  'border-slate-300 focus:border-brand-500 focus:ring-brand-200' => ! $errors->has($name),
                  'border-red-400 focus:border-red-500 focus:ring-red-200'       => $errors->has($name),
              ]) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
