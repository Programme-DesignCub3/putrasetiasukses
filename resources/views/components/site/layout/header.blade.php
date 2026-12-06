@php
    $navigation = [
        ['label' => __('site.navigation.home'), 'key' => 'home', 'url' => route('home')],
        ['label' => __('site.navigation.about'), 'key' => 'about', 'url' => route('about')],
        ['label' => __('site.navigation.products'), 'key' => 'products.*', 'url' => route('products.index')],
        ['label' => __('site.navigation.projects'), 'key' => 'projects.*', 'url' => route('projects.index')],
        ['label' => __('site.navigation.articles'), 'key' => 'articles.*', 'url' => route('articles.index')],
        ['label' => __('site.navigation.contact'), 'key' => 'contact', 'url' => route('contact')],
    ];
@endphp

<header class="sticky top-0 z-40 bg-white shadow-sm" x-data="{ open: false }" @keydown.escape.window="open = false">
    <x-site.header.note />
    <x-site.layout.container
        class="clamp-[py,4,7] max-w-384! mx-auto px-4">
        <div class="flex items-center justify-between gap-3">
            <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                <button class="inline-flex size-10 shrink-0 items-center justify-center rounded-md border border-zinc-200 text-black xl:hidden"
                    type="button" @click="open = !open" :aria-expanded="open" aria-controls="mobile-menu"
                    aria-label="{{ __('site.navigation.menu') }}">
                    <x-lucide-menu class="size-5" x-show="!open" />
                    <x-lucide-x class="size-5" x-show="open" x-cloak />
                </button>

                <a class="clamp-[basis,10,20] shrink-0" href="{{ route('home') }}">
                    <x-site.logo />
                </a>
                <div class="min-w-0 flex-col uppercase leading-tight sm:flex">
                    <p class="clamp-[text,sm,1.75rem] font-semibold">
                        PT PUTRA SETIA SUKSES BERSAMA
                    </p>
                    <p class="clamp-[text,2xs,sm] hidden text-zinc-600 sm:block">
                        {{ __('site.tagline') }}
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <x-site.header.search />
                <div class="hidden sm:block">
                    <x-site.language-switcher />
                </div>
            </div>
        </div>
    </x-site.layout.container>

    <div id="mobile-menu" class="border-t border-zinc-200 bg-white xl:hidden" x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="open = false">
        <nav class="max-w-384! mx-auto px-4 py-3" aria-label="Navigasi mobile">
            <div class="flex flex-col">
                @foreach ($navigation as $item)
                    <a href="{{ $item['url'] }}" @class([
                        'flex items-center justify-between rounded-lg px-3 py-3 text-sm font-semibold uppercase tracking-wide transition',
                        'bg-brand-red text-white' => request()->routeIs('*.' . $item['key']),
                        'text-zinc-800 hover:bg-zinc-100' => ! request()->routeIs('*.' . $item['key']),
                    ]) @click="open = false">
                        <span>{{ $item['label'] }}</span>
                        <x-lucide-chevron-right class="size-4 opacity-60" />
                    </a>
                @endforeach
            </div>

            <div class="mt-3 flex items-center justify-between gap-3 border-t border-zinc-200 px-1 pt-3 sm:hidden">
                <span class="text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ __('site.language') ?? 'Language' }}</span>
                <x-site.language-switcher />
            </div>
        </nav>
    </div>
</header>

<div class="hidden bg-white xl:block">
    <x-site.layout.container class="max-w-384! mx-auto px-4 pb-3">
        <x-site.header.nav />
    </x-site.layout.container>
</div>

<div class="bg-white">
    <x-site.layout.container class="max-w-384! mx-auto px-4 pb-3">
        <x-site.header.nav />
    </x-site.layout.container>
</div>
