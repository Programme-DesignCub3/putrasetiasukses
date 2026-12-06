<x-layouts.app active-section="search">
    <main>
        {{-- <x-site.layout.page-hero :title="__('search.title')" :image="asset('assets/about/about-header.png')" /> --}}

        <x-site.layout.container class="clamp-[py,10,16]">
            <h1 class="sr-only">{{ __('search.title') }}</h1>
            <div class="rounded-2xl bg-white clamp-[p,4,8] shadow-lg ring-1 ring-black/5">
                <livewire:search-results />
            </div>
        </x-site.layout.container>
    </main>
</x-layouts.app>
