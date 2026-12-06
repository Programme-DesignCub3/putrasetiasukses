@php
    $breadcrumbs = [
        ['name' => __('Home'), 'url' => route('home')],
        ['name' => __('Tentang Kami'), 'url' => route('about')],
    ];
@endphp

@push('schemas')
    <x-seo.breadcrumbs :items="$breadcrumbs" />
@endpush

<x-layouts.app>
    <main>
        <x-site.layout.page-hero :title="__('about.title')" :headline="__('about.headline')" :subheadline="__('about.subheadline')" :image="asset('assets/about/about-header-1600.webp')" />

        <x-site.layout.container class="clamp-[py,10,16]">
            <div class="grid grid-cols-1 gap-6 overflow-hidden rounded-2xl bg-white p-4 shadow-lg ring-1 ring-black/5 sm:p-6 lg:grid-cols-[38%_1fr] lg:gap-10 lg:p-8">
                <div class="overflow-hidden rounded-xl max-lg:aspect-4/3 lg:relative lg:min-h-96">
                    <img class="h-full w-full object-cover lg:absolute lg:inset-0"
                        src="{{ asset('assets/about/about-1-1200.webp') }}"
                        srcset="{{ asset('assets/about/about-1-800.webp') }} 800w, {{ asset('assets/about/about-1-1200.webp') }} 1200w"
                        sizes="(min-width: 1024px) 38vw, 100vw" alt="Material baja {{ __('site.company_name') }}"
                        width="1200" height="1600" loading="eager" decoding="async">
                </div>

                <div class="flex flex-col justify-center">
                    <img class="w-44 max-w-full sm:w-56" src="{{ asset('assets/logo.png') }}" alt="{{ __('site.company_name') }} logo" width="280" height="31" loading="lazy" decoding="async">

                    <div class="mt-6 flex max-w-2xl flex-col gap-4 text-sm leading-relaxed text-zinc-700 sm:text-base">
                        {!! __('about.section-1') !!}
                    </div>
                </div>
            </div>
        </x-site.layout.container>

        <x-site.layout.container class="clamp-[pb,10,14]">
            <div class="grid gap-6 rounded-2xl bg-white p-6 shadow-lg ring-1 ring-black/5 sm:p-8 md:grid-cols-[1fr_auto_1fr] md:gap-10">
                <article class="text-center">
                    <h2 class="text-brand-red clamp-[text,2xl,3xl] font-black uppercase">{{ __('about.vision.title') }}</h2>
                    <p class="mt-5 text-sm leading-relaxed text-zinc-700 sm:text-base">
                        {{ __('about.vision.content') }}</p>
                </article>

                <div class="bg-brand-red/20 hidden w-px md:block"></div>

                <article class="border-brand-red/20 border-t pt-6 text-center md:border-t-0 md:pt-0">
                    <h2 class="text-brand-red clamp-[text,2xl,3xl] font-black uppercase">{{ __('about.mission.title') }}</h2>
                    <p class="mt-5 text-sm leading-relaxed text-zinc-700 sm:text-base">
                        {{ __('about.mission.content') }}</p>
                </article>
            </div>
        </x-site.layout.container>

        <section class="clamp-[pb,10,14]">
            <x-site.layout.container>
                <div class="overflow-hidden rounded-2xl bg-brand-red shadow-xl ring-1 ring-black/10">
                    <div class="px-4 pt-8 sm:px-8 sm:pt-10">
                        <x-site.section-heading :title="__('about.video')" :prominent="true" />
                    </div>
                    <div class="clamp-[px,4,8] clamp-[pb,4,8]">
                        <x-about.video-frame :url="$aboutPage['youtube_url'] ?? null" />
                    </div>
                </div>
            </x-site.layout.container>
        </section>
    </main>
</x-layouts.app>
