{{-- $options: collection/array of id => label --}}
@props(['name', 'label', 'options', 'selected' => null, 'placeholder' => '-- Select --'])
<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
    <select name="{{ $name }}" id="{{ $name }}"
            {{ $attributes->class([
                'block w-full rounded-lg border bg-white px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2',
                'border-slate-300 focus:border-brand-500 focus:ring-brand-200' => ! $errors->has($name),
                'border-red-400 focus:border-red-500 focus:ring-red-200'       => $errors->has($name),
            ]) }}>
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $id => $text)
            <option value="{{ $id }}" @selected((string) old($name, $selected) === (string) $id)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
