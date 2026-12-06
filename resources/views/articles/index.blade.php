@php
    $breadcrumbs = [
        ['name' => __('Home'), 'url' => route('home')],
        ['name' => __('Artikel'), 'url' => route('articles.index')],
    ];
@endphp

@push('schemas')
    <x-seo.breadcrumbs :items="$breadcrumbs" />
@endpush

<x-layouts.app active-section="articles">
    <main>
        {{-- <x-site.layout.page-hero :title="__('articles.title')" :image="asset('assets/home/sector-2.png')" /> --}}

        <x-site.layout.container class="clamp-[py,10,14]">
            <x-site.section-heading class="text-left!" titleClass="text-brand-red!" :level="2" :title="__('articles.latest')" />

            <div class="relative mt-8 rounded-2xl bg-white clamp-[p,3,6] shadow-lg ring-1 ring-black/5" data-featured-articles>
                <div class="featured-articles-swiper swiper">
                    <div class="swiper-wrapper">
                        @foreach ($latestArticles as $article)
                            <div class="swiper-slide">
                                <x-articles.article-card :article="$article" />
                            </div>
                        @endforeach
                    </div>
                </div>

                <x-site.slider-nav class="slider-nav-prev" direction="prev" />
                <x-site.slider-nav class="slider-nav-next" direction="next" />
            </div>
        </x-site.layout.container>

        <x-site.layout.container class="clamp-[pb,12,16]">
            <x-site.section-heading class="text-left!" titleClass="text-brand-red!" :title="__('articles.all')" />

            <div class="mt-6 rounded-2xl bg-white clamp-[p,4,8] shadow-lg ring-1 ring-black/5">
                <livewire:article-list :excluded-ids="$latestArticleIds" />
            </div>
        </x-site.layout.container>
    </main>
</x-layouts.app>
