@props([
    'faqs' => [],
])

<div x-data="{ active: null }">
    <div class="flex flex-col gap-3">
        @foreach ($faqs as $index => $faq)
            <div class="rounded-2xl bg-white px-5 py-4 shadow-sm ring-1 ring-black/5 sm:px-6">
                <button
                    class="flex w-full items-center justify-between gap-4 text-left text-sm font-bold leading-snug text-zinc-800 sm:text-base"
                    type="button" @click="active = (active === {{ $index }} ? null : {{ $index }})"
                    :aria-expanded="active === {{ $index }}">
                    <span>{{ $faq['question'] }}</span>
                    <x-lucide-chevron-down class="size-5 shrink-0 text-zinc-400 transition-transform duration-200"
                        x-bind:class="{ 'rotate-180': active === {{ $index }} }" stroke-width="2" />
                </button>
                <div class="overflow-hidden pt-3 text-sm leading-relaxed text-zinc-600"
                    x-show="active === {{ $index }}" x-transition:enter="transition-all duration-200 ease-out"
                    x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0" x-cloak>
                    <p>{{ $faq['answer'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
