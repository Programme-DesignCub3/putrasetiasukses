<x-layouts.app body-class="bg-white font-sans text-brand-ink antialiased">
    <main>
        {{-- * Header --}}
        <x-site.layout.container class="max-w-368! clamp-[mt,2,4] clamp-[px,3,8]">
            <div
                class="clamp-[min-h,22rem,34rem] clamp-[rounded,1.5rem,2rem] grid items-end overflow-hidden bg-black/55 bg-[url(/public/assets/home/sector-2.png)] bg-cover bg-center text-white bg-blend-multiply">
                <div class="clamp-[p,5,10] max-w-4xl">
                    <p class="clamp-[text,0.65rem,sm] mb-3 font-semibold uppercase tracking-[0.2em] text-white/80">PT
                        Putra Setia Sukses Bersama</p>
                    <h1 class="clamp-[text,2rem,5xl] max-w-3xl font-black leading-[0.98]">
                        Trusted Steel
                        <br>Solution Since <span class="text-brand-red-light">1993</span>
                    </h1>
                    <p class="clamp-[text,sm,xl] mt-4 max-w-2xl font-medium leading-relaxed text-white/90">
                        Your Trusted Partner for Quality Steel Materials
                    </p>

                    <div class="clamp-[mt,5,8] flex flex-col gap-3 sm:flex-row sm:items-center">
                        <a class="bg-brand-red hover:bg-brand-red-dark clamp-[px,5,7] clamp-[py,3,4] clamp-[text,sm,lg] inline-flex items-center justify-center gap-3 rounded-2xl font-bold transition"
                            href="{{ route('contact') }}">
                            <span>Request Quotation</span>
                            <x-lucide-arrow-right class="size-5 shrink-0" />
                        </a>

                        <a class="clamp-[px,5,7] clamp-[py,3,4] clamp-[text,sm,lg] inline-flex items-center justify-center rounded-2xl border-2 border-white/90 font-semibold text-white transition hover:bg-white hover:text-black"
                            href="{{ route('products.index') }}">
                            Explore Product
                        </a>
                    </div>
                </div>
            </div>
        </x-site.layout.container>

        {{-- * Product catalog section --}}
        <x-site.layout.container class="clamp-[my,8,12]">
            <div class="clamp-[p,4,8] rounded-2xl bg-white shadow-lg ring-1 ring-black/5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <x-site.section-heading class="text-brand-red! mb-0! text-left!" subtitleClass="text-zinc-600 pt-2"
                        title="product catalog" subtitle="Browse our range of steel products" />

                    <a class="text-brand-red text-sm font-semibold hover:underline lg:hidden"
                        href="{{ route('products.index') }}">View All Categories &gt;</a>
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
                                        src="{{ $category->image_url }}" alt="{{ $category->name }}" width="200" height="200" loading="lazy"
                                        decoding="async"
                                        data-fallback="{{ asset('assets/placeholder-image.svg') }}" data-fallback-remove="object-cover" data-fallback-add="object-contain p-2">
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
            </div>
        </x-site.layout.container>

        <x-site.layout.container class="my-12">
            <x-site.section-heading class="text-brand-red! font-normal uppercase" title="Our product" />

            <livewire:product-list :compact="true" />
        </x-site.layout.container>

        <x-site.layout.container class="clamp-[my,8,12]">
            <div class="clamp-[p,4,8] rounded-2xl bg-white shadow-lg ring-1 ring-black/5">
                <x-about.section.gallery :data="$aboutPage['gallery_images'] ?? []" />
            </div>
        </x-site.layout.container>


        {{-- * Advantage --}}
        <section class="bg-brand-red clamp-[my,8,14] clamp-[py,10,16] shadow-xl ring-1 ring-black/5">
            <x-site.layout.container>
                <x-site.section-heading :title="__('home.advantages_title')" :subtitle="__('home.advantages_subtitle')" />

                <div class="clamp-[mt,6,10] grid gap-4 md:grid-cols-2">
                    @foreach ($advantages as $advantage)
                        <div
                            class="flex items-center gap-4 rounded-2xl bg-white p-4 shadow-md ring-1 ring-black/5 sm:p-5">
                            <div class="bg-brand-red shrink-0 rounded-xl p-2.5 text-white shadow-sm">
                                <x-dynamic-component class="size-5 sm:size-6"
                                    component="lucide-{{ $advantage['icon'] }}" />
                            </div>

                            <h3 class="clamp-[text,sm,base] font-semibold leading-snug text-zinc-800">
                                {{ $advantage['copy'] }}</h3>
                        </div>
                    @endforeach
                </div>
            </x-site.layout.container>
        </section>

        @if ($partners->isNotEmpty())
            <x-site.layout.container class="clamp-[px,4,14]! clamp-[my,8,14] flex flex-col gap-4">
                <x-site.section-heading title="{{ __('home.partners_title') }}"
                    titleClass="uppercase text-brand-red" />

                <div class="clamp-[p,5,14] rounded-2xl bg-white shadow-lg ring-1 ring-black/5">
                    <div
                        class="clamp-[gap-x,8,16] clamp-[gap-y,6,8] flex flex-wrap items-center justify-center max-sm:flex-col">
                        @foreach ($partners as $partner)
                            <img class="h-8 w-auto max-w-36 object-contain transition duration-300 ease-out hover:-translate-y-1 hover:scale-110 motion-reduce:transform-none sm:h-10"
                                src="{{ $partner->logo }}" alt="{{ $partner->name }}" width="200" height="80" loading="lazy" decoding="async"
                                data-fallback="{{ asset('assets/placeholder-image.svg') }}" data-fallback-add="opacity-60 grayscale">
                        @endforeach
                    </div>
                </div>
            </x-site.layout.container>
        @endif

        @if ($projects->isNotEmpty())
            <x-site.layout.container class="clamp-[my,10,16]">
                <div class="clamp-[p,4,8] rounded-2xl bg-white shadow-lg ring-1 ring-black/5" data-home-projects>
                    <x-site.section-heading title="{{ __('home.projects_title') }}" titleClass="text-brand-red!" />

                    <div class="relative mt-4">
                        <x-site.slider-nav class="slider-nav-prev clamp-[left,2,-12,@md]" direction="prev" />

                        <div class="home-projects-swiper swiper min-w-0 flex-1 overflow-hidden pb-2">
                            <div class="swiper-wrapper">
                                @foreach ($projects as $project)
                                    <div class="swiper-slide !flex !h-auto">
                                        <x-projects.project-card :project="$project" />
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <x-site.slider-nav class="slider-nav-next clamp-[right,2,-12,@md]" direction="next" />
                    </div>
                </div>
            </x-site.layout.container>
        @endif


    </main>
</x-layouts.app>
