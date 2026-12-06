@props([
    'name' => '',
    'label' => '',
    'required' => false,
    'rows' => 6,
    'colSpan' => null,
])

<label @class([
    'block text-sm font-bold',
    $colSpan => (bool) $colSpan,
])>
    {{ $label }}
    <textarea
        class="mt-2 w-full bg-zinc-200 px-4 py-3 text-black"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        {{ $required ? 'required' : '' }}
        {{ $attributes->except(['name', 'label', 'required', 'rows', 'colSpan']) }}
    >{{ old($name) }}</textarea>
    @error($name)
        <p class="mt-1 text-sm font-semibold text-red-500" id="{{ $name }}-error" role="alert">{{ $message }}</p>
    @enderror
</label>
