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
        <div class="flex items-center justify-between clamp-[gap,2,4]">
            <div class="flex min-w-0 items-center clamp-[gap,2,4]">
                <button class="inline-flex clamp-[size,9,10] shrink-0 items-center justify-center rounded-lg border border-zinc-200 text-black transition hover:bg-zinc-50 xl:hidden"
                    type="button" @click="open = !open" :aria-expanded="open" aria-controls="mobile-menu"
                    aria-label="{{ __('site.navigation.menu') }}">
                    <x-lucide-menu class="size-5" x-show="!open" />
                    <x-lucide-x class="size-5" x-show="open" x-cloak />
                </button>

                <a class="clamp-[w,10,20] shrink-0" href="{{ route('home') }}">
                    <x-site.logo />
                </a>
                <div class="min-w-0 leading-tight uppercase">
                    <p class="clamp-[text,0.72rem,1.75rem] font-semibold text-zinc-950">
                        PT Putra Setia Sukses Bersama
                    </p>
                    <p class="clamp-[text,0.55rem,sm] mt-0.5 hidden text-zinc-600 sm:block">
                        {{ __('site.tagline') }}
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 items-center clamp-[gap,2,3]">
                <div class="hidden w-72 md:block lg:w-96">
                    <x-site.header.search id="header-search-desktop" />
                </div>
                <x-site.language-switcher />
            </div>
        </div>
    </x-site.layout.container>

    <div id="mobile-menu" class="border-t border-zinc-200 bg-white xl:hidden" x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="open = false">
        <nav class="max-w-384! mx-auto clamp-[px,4,6] clamp-[py,3,4]" aria-label="Navigasi mobile">
            <div class="mb-3 border-b border-zinc-200 pb-3 md:hidden">
                <p class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-zinc-500">{{ __('search.title') }}</p>
                <x-site.header.search id="header-search-mobile" />
            </div>

            <div class="flex flex-col clamp-[gap,1,1.5]">
                @foreach ($navigation as $item)
                    <a href="{{ $item['url'] }}" @class([
                        'flex items-center justify-between rounded-xl clamp-[px,3,4] clamp-[py,2.5,3] text-sm font-semibold uppercase tracking-wide transition',
                        'bg-brand-red text-white shadow-sm' => request()->routeIs('*.' . $item['key']),
                        'text-zinc-800 hover:bg-zinc-100' => ! request()->routeIs('*.' . $item['key']),
                    ]) @click="open = false">
                        <span>{{ $item['label'] }}</span>
                        <x-lucide-chevron-right class="size-4 opacity-60" />
                    </a>
                @endforeach
            </div>
        </nav>
    </div>
</header>

<div class="hidden bg-white xl:block">
    <x-site.layout.container class="max-w-384! mx-auto px-4 pb-3">
        <x-site.header.nav />
    </x-site.layout.container>
</div>
