@php
    // Switch hero: 'classic' (lama) | 'coils' (desain client).
    $heroVariant = 'coils';
@endphp

<x-layouts.app body-class="bg-white font-sans text-brand-ink antialiased">
    <main>
        <x-dynamic-component :component="'site.hero.' . $heroVariant" />

        {{-- * Product catalog section --}}
        <x-site.layout.container class="clamp-[my,8,12]">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <x-site.section-heading class="text-brand-red! mb-0! text-left!" subtitleClass="text-black pt-0! m-0!"
                    :title="__('home.catalog_title')" :subtitle="__('home.catalog_subtitle')" />

                <a class="text-brand-red text-sm font-semibold hover:underline lg:hidden"
                    href="{{ route('products.index') }}">{{ __('home.catalog_view_all') }} &gt;</a>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6" data-stagger-from="center"
                data-stagger-step="0.045" x-data="staggerList">
                @foreach ($productCategories as $category)
                    <a @class([
                        'group flex items-center gap-3 rounded-2xl border border-zinc-200 bg-white p-3 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-brand-red/40 hover:shadow-md motion-reduce:transform-none sm:p-4',
                        'max-lg:hidden' => $loop->index > 5 || $loop->index > 12,
                    ])
                        href="{{ route('products.index', ['category' => $category->slug]) }}">
                        <div
                            class="grid size-11 shrink-0 grid-cols-1 grid-rows-1 content-center items-center justify-items-center overflow-hidden rounded-full bg-zinc-100 ring-1 ring-black/5 sm:size-12">
                            @if ($category->image_url)
                                <img class="size-full object-cover transition duration-500 group-hover:scale-110"
                                    data-fallback="{{ asset('assets/placeholder-image.svg') }}"
                                    data-fallback-remove="object-cover" data-fallback-add="object-contain p-2"
                                    src="{{ $category->image_url }}" alt="{{ $category->name }}" width="200"
                                    height="200" loading="lazy" decoding="async">
                            @else
                                <img class="size-full object-contain p-2 opacity-70 grayscale"
                                    src="{{ asset('assets/placeholder-image.svg') }}" alt="{{ $category->name }}"
                                    width="200" height="200" loading="lazy" decoding="async">
                            @endif
                        </div>
                        <div class="min-w-0 text-left">
                            <p class="text-sm font-semibold leading-snug text-zinc-900">{{ $category->name }}</p>
                            @if (app()->getLocale() !== 'en')
                                <p class="mt-0.5 text-xs text-zinc-500">
                                    {{ $category->getTranslation('name', 'en') }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </x-site.layout.container>

        <x-site.layout.container class="my-12">
            <x-site.section-heading class="text-brand-red! font-normal uppercase" :title="__('home.product_section_title')" />

            <livewire:product-list :compact="true" />
        </x-site.layout.container>

        <x-site.layout.container class="clamp-[my,8,12]">
            <div
                class="clamp-[p,4,8] rounded-2xl bg-white shadow-lg ring-1 ring-black/5 max-sm:rounded-none max-sm:bg-transparent max-sm:p-0 max-sm:shadow-none max-sm:ring-0">
                <x-about.section.gallery :data="$aboutPage['gallery_images'] ?? []" />
            </div>
        </x-site.layout.container>

        {{-- * latest Article --}}
        @if ($latestArticle->isNotEmpty())
            <x-site.layout.container class="my-12">
                <div data-home-articles>
                    <x-site.section-heading title="NEWS & ARTICLES" titleClass="text-brand-red " />

                    <div class="relative mt-4">
                        <x-site.slider-nav class="slider-nav-prev clamp-[left,-6,-12,@md]" direction="prev" />

                        <div class="swiper min-w-0 flex-1 overflow-hidden" id="home-articles-swiper">
                            <div class="swiper-wrapper">
                                @foreach ($latestArticle as $article)
                                    <div class="swiper-slide">
                                        <x-articles.home-slider-card :article="$article" />
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <x-site.slider-nav class="slider-nav-next clamp-[right,-6,-12,@md]" direction="next" />
                    </div>
                </div>
            </x-site.layout.container>
        @endif

        {{-- * Advantage --}}
        <x-home.advantages :items="$advantages" />

        <x-home.partners :partners="$partners" />

        <x-home.cta />




    </main>
</x-layouts.app>
