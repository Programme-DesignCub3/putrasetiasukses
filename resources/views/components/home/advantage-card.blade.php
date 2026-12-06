@props([
    'icon' => 'star',
    'title' => '',
    'copy' => '',
])

<div class="flex items-center gap-4 sm:items-start sm:gap-3">
    <div
        class="bg-brand-red flex size-12 shrink-0 items-center justify-center rounded-md text-white shadow-sm sm:size-auto sm:rounded-lg sm:p-2.5">
        <x-dynamic-component :component="'lucide-' . $icon" class="size-6 sm:size-5" stroke-width="2.5" />
    </div>
    <div class="min-w-0">
        <p class="text-lg font-bold leading-tight text-brand-red sm:text-sm">{{ $title }}</p>
        <p class="mt-0.5 text-sm leading-snug text-brand-red/80 sm:mt-1 sm:text-[13px]">{{ $copy }}</p>
    </div>
</div>
