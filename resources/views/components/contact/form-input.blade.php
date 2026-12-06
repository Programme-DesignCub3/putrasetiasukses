@props([
    'name' => '',
    'label' => '',
    'type' => 'text',
    'required' => false,
    'colSpan' => null,
])

<label @class([
    'block text-sm font-bold',
    $colSpan => (bool) $colSpan,
])>
    {{ $label }}
    <input
        class="mt-2 w-full bg-zinc-200 px-4 py-3 text-black"
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ old($name) }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        {{ $required ? 'required' : '' }}
        {{ $attributes->except(['name', 'label', 'type', 'required', 'colSpan']) }}
    >
    @error($name)
        <p class="mt-1 text-sm font-semibold text-red-500" id="{{ $name }}-error" role="alert">{{ $message }}</p>
    @enderror
</label>
