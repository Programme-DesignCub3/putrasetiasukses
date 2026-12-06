<x-layouts.app body-class="bg-white font-sans text-brand-ink antialiased">
    <main>
        {{-- * Header --}}
        <x-site.layout.container
            class="max-w-368! clamp-[mt,2,4] clamp-[px,3,8]">
            <div
                class="clamp-[min-h,22rem,34rem] clamp-[rounded,1.5rem,2rem] grid items-end overflow-hidden bg-black/55 bg-[url(/public/assets/home/sector-2.png)] bg-cover bg-center text-white bg-blend-multiply">
                <div class="clamp-[p,5,10] max-w-4xl">
                    <p class="clamp-[text,0.65rem,sm] mb-3 font-semibold uppercase tracking-[0.2em] text-white/80">PT Putra Setia Sukses Bersama</p>
                    <h1 class="clamp-[text,2rem,5xl] max-w-3xl font-black leading-[0.98]">
                        Trusted Steel
                        <br>Solution Since <span class="text-brand-red">1993</span>
                    </h1>
                    <p class="clamp-[text,sm,xl] mt-4 max-w-2xl font-medium leading-relaxed text-white/90">
                        Your Trusted Partner for Quality Steel Materials
                    </p>

                    <div class="clamp-[mt,5,8] flex flex-col gap-3 sm:flex-row sm:items-center">
                        <a class="bg-brand-red hover:bg-brand-red-dark inline-flex items-center justify-center gap-3 rounded-2xl clamp-[px,5,7] clamp-[py,3,4] clamp-[text,sm,lg] font-bold transition"
                            href="{{ route('contact') }}">
                            <span>Request Quotation</span>
                            <x-lucide-arrow-right class="size-5 shrink-0" />
                        </a>

                        <a class="inline-flex items-center justify-center rounded-2xl border-2 border-white/90 clamp-[px,5,7] clamp-[py,3,4] clamp-[text,sm,lg] font-semibold text-white transition hover:bg-white hover:text-black"
                            href="{{ route('products.index') }}">
                            Explore Product
                        </a>
                    </div>
                </div>
            </div>
        </x-site.layout.container>

        {{-- * Product catalog section --}}
        <x-site.layout.container class="my-8 text-center">
            <div class="flex items-start justify-between">
                <x-site.section-heading class="text-brand-red! text-left!" subtitleClass="text-black pt-2"
                    title="product catalog" subtitle="Browse our range of steel products" />

                <a class="lg:hidden" href="{{ route('products.index') }}">View All Categories &gt;</a>

            </div>

            <div class="grid grid-cols-2 grid-rows-2 gap-4 sm:grid-cols-3 lg:grid-cols-6" x-data="staggerList"
                data-stagger-from="center" data-stagger-step="0.045">
                @foreach ($productCategories as $category)
                    <a @class([
                        'group flex items-center gap-2 rounded-2xl border border-black/35 p-4 pr-3 transition duration-300 hover:-translate-y-0.5 hover:border-brand-red hover:shadow-sm motion-reduce:transform-none',
                        'max-lg:hidden' => $loop->index > 5 || $loop->index > 12,
                    ]) href="{{ route('products.index', ['category' => $category->slug]) }}">
                        <div
                            class="grid size-12 shrink-0 grid-cols-1 grid-rows-1 content-center items-center justify-items-center overflow-hidden rounded-full bg-zinc-200">
                            @if ($category->image_url)
                                <img class="size-full object-cover transition duration-500 group-hover:scale-110"
                                    src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy" decoding="async"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/placeholder-image.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-2');">
                            @else
                                <img class="size-full object-contain p-2 opacity-70 grayscale" src="{{ asset('assets/placeholder-image.svg') }}"
                                    alt="{{ $category->name }}" loading="lazy" decoding="async">
                            @endif
                        </div>
                        <div class="text-left text-sm">
                            <p class="font-semibold">{{ $category->name }}</p>
                            @if (app()->getLocale() !== 'en')
                                <p>{{ $category->getTranslation('name', 'en') }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </x-site.layout.container>

        <x-site.layout.container class="my-12">
            <x-site.section-heading class="text-brand-red! font-normal uppercase" title="Our product" />

            <livewire:product-list :compact="true" />
        </x-site.layout.container>

        <x-site.layout.container>
            <x-about.section.gallery :data="$aboutPage['gallery_images'] ?? []" />
        </x-site.layout.container>


        {{-- * Advantage --}}
        <section class="bg-brand-red my-12 py-8">
            <x-site.section-heading :title="__('home.advantages_title')" :subtitle="__('home.advantages_subtitle')" />

            <div class="my-4 flex flex-col gap-4 pt-8 md:grid md:grid-cols-2">
                @foreach ($advantages as $advantage)
                    <div class="flex items-center gap-4 rounded-xl bg-white p-5 py-4">

                        <div class="bg-brand-red rounded-lg p-2 text-white">
                            <x-dynamic-component class="size-6" component="lucide-{{ $advantage['icon'] }}" />
                        </div>

                        <div class="">
                            <h3 class="clamp-[text,xs,base]">{{ $advantage['copy'] }}</h3>
                            {{-- <p>{{ $advantage['copy'] }}</p> --}}
                        </div>
                    </div>
                @endforeach

            </div>
        </section>

        @if ($partners->isNotEmpty())
            <x-site.layout.container class="clamp-[px,7,14]! my-12 flex flex-col gap-4">
                <x-site.section-heading title="{{ __('home.partners_title') }}" titleClass="uppercase text-brand-red" />

                <div class="rounded-2xl bg-white p-8 shadow-top-center sm:p-14">
                    <div class="flex flex-wrap items-center justify-center gap-x-16 gap-y-8 max-sm:flex-col">
                        @foreach ($partners as $partner)
                            <img class="h-8 w-auto max-w-36 object-contain transition duration-300 ease-out hover:-translate-y-1 hover:scale-110 motion-reduce:transform-none sm:h-10"
                                src="{{ $partner->logo }}" alt="{{ $partner->name }}" loading="lazy" decoding="async"
                                onerror="this.onerror=null;this.src='{{ asset('assets/placeholder-image.svg') }}';this.classList.add('opacity-60','grayscale');">
                        @endforeach
                    </div>
                </div>
            </x-site.layout.container>
        @endif

        @if ($projects->isNotEmpty())
            <x-site.layout.container class="my-12">
                <div data-home-projects>
                    <x-site.section-heading title="{{ __('home.projects_title') }}" />

                    <div class="relative mt-4">
                        <x-site.slider-nav class="slider-nav-prev clamp-[left,2,-12,@md]" direction="prev" />

                        <div class="home-projects-swiper swiper min-w-0 flex-1 overflow-hidden">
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
