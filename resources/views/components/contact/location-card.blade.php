@props([
    'label' => '',
    'address' => '',
])

<div class="flex gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-black/5">
    <span class="bg-brand-red flex size-12 flex-none items-center justify-center rounded-full shadow-sm sm:size-14">
        <x-lucide-map-pin class="size-6 text-white sm:size-7" />
    </span>
    <p class="text-sm leading-relaxed text-zinc-700 sm:text-base"><strong class="block text-black">{{ $label }}</strong>{{ $address }}</p>
</div>
