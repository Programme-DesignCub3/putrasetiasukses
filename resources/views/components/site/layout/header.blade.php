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

<div class="contents" x-data="siteHeader" @keydown.escape.window="closeMenu()" @resize.window="syncNavHeight()"
    @scroll.window="syncScroll()">
    <header class="sticky top-0 z-40 bg-white shadow-sm" @mouseenter="reveal = true" @mouseleave="reveal = false"
        @focusin="reveal = true" @focusout="if (!$el.contains($event.relatedTarget)) reveal = false">
    <x-site.header.note />
    <x-site.layout.container class="clamp-[py,4,7] max-w-384! mx-auto px-4">
        <div class="clamp-[gap,4,8] flex items-center justify-between">
            <div class="clamp-[gap,2,4] flex min-w-0 flex-1 items-center">
                <button
                    class="clamp-[size,9,10] inline-flex shrink-0 items-center justify-center rounded-lg border border-zinc-200 text-black transition hover:bg-zinc-50 xl:hidden"
                    type="button" @click="toggleMenu()" :aria-expanded="open" aria-controls="mobile-menu"
                    aria-label="{{ __('site.navigation.menu') }}">
                    <x-lucide-menu class="size-5" x-show="!open" />
                    <x-lucide-x class="size-5" x-show="open" x-cloak />
                </button>

                <a class="clamp-[w,10,20] shrink-0" href="{{ route('home') }}">
                    <x-site.logo />
                </a>
                <div class="min-w-0 uppercase leading-tight">
                    <p class="clamp-[text,0.72rem,1.75rem] font-display font-semibold leading-tight text-zinc-950">
                        PT Putra Setia Sukses Bersama
                    </p>
                    <p class="clamp-[text,0.55rem,sm] font-body mt-0.5 text-zinc-600">
                        {{ __('site.tagline') }}
                    </p>
                </div>
            </div>

            <div class="clamp-[gap,2,3] flex shrink-0 items-center justify-end lg:min-w-0 lg:flex-1">
                <div class="hidden w-full min-w-0 lg:block">
                    <x-site.header.search id="header-search-desktop" />
                </div>
                <div class="shrink-0">
                    <x-site.language-switcher />
                </div>
            </div>
        </div>
    </x-site.layout.container>

    <div class="absolute inset-x-0 top-full border-t border-zinc-200 bg-white xl:hidden" id="mobile-menu" x-ref="mobileMenu" x-show="open" x-cloak
        @click.outside="closeMenu()">
        <nav class="max-w-384! clamp-[px,4,6] clamp-[py,3,4] mx-auto" aria-label="Navigasi mobile">
            <div class="mb-3 border-b border-zinc-200 pb-3 lg:hidden" data-mobile-nav-item>
                <x-site.header.search id="header-search-mobile" />
            </div>

            <div class="clamp-[gap,1,1.5] flex flex-col">
                @foreach ($navigation as $item)
                    <a href="{{ $item['url'] }}" data-mobile-nav-item @class([
                        'flex items-center justify-between rounded-xl clamp-[px,3,4] clamp-[py,2.5,3] text-[0.8125rem] font-semibold uppercase tracking-wide transition',
                        'bg-brand-red text-white shadow-sm' => request()->routeIs(
                            '*.' . $item['key']),
                        'text-zinc-800 hover:bg-zinc-100' => !request()->routeIs(
                            '*.' . $item['key']),
                    ]) @click="open = false">
                        <span>{{ $item['label'] }}</span>
                        <x-lucide-chevron-right class="size-4 opacity-60" />
                    </a>
                @endforeach
            </div>
        </nav>
    </div>

    <div x-ref="nav"
        class="absolute inset-x-0 top-full hidden overflow-hidden bg-white transition-all duration-300 ease-out motion-reduce:transition-none xl:block"
        :class="(!scrolled || reveal) ? 'max-h-28 opacity-100' : 'max-h-0 opacity-0'">
        <x-site.layout.container class="max-w-384! mx-auto px-4 pb-3">
            <x-site.header.nav />
        </x-site.layout.container>
    </div>
    </header>

    <div class="hidden xl:block" :style="{ height: navHeight + 'px' }" aria-hidden="true"></div>

    <div class="fixed inset-0 z-30 bg-black/50 xl:hidden" x-show="open" x-cloak @click="closeMenu()"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" aria-hidden="true"></div>
</div>
