<x-layouts.app body-class="bg-white font-sans text-brand-ink antialiased">
    <main>
        {{-- * Header --}}
        <x-site.layout.container
            class="h-137.5 clamp-[py,5,7] max-w-368! rounded-4xl grid grid-cols-1 grid-rows-1 items-center bg-black/50 bg-[url(/public/assets/home/sector-2.png)] bg-cover bg-center text-white bg-blend-multiply backdrop-brightness-50">
            <div class="p-8">
                <h1 class="clamp-[text,xl,6xl] font-bold">Trusted Steel
                    <br>Solution Since <span class="text-brand-red">1993</span>
                </h1>
                <p class="clamp-[text,base,xl] font-semibold">Your Trusted Partner for Quality Steel Materials</p>
                <div class="clamp-[text,lg,4xl] mt-2 flex flex-wrap items-center gap-4 font-semibold">
                    <a class="bg-brand-red inline-flex w-min max-w-3xl shrink grow-0 items-center justify-between gap-1 gap-x-4 rounded-3xl p-4 pr-6"
                        href="{{ route('contact') }}">
                        <span class="leading- basis-2/3">Request Quotation</span>
                        <span class="ml-20">&gt;</span>
                    </a>

                    <a class="border-6 inline-block h-fit rounded-3xl border-white px-6 py-4"
                        href="{{ route('contact') }}">
                        Explore Product
                    </a>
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

                <div class="rounded-2xl bg-white p-6 shadow-top-center sm:p-10">
                    <div class="grid grid-cols-2 place-items-center gap-x-8 gap-y-8 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6"
                        x-data="staggerList" data-stagger-from="center" data-stagger-step="0.03">
                        @foreach ($partners as $partner)
                            <div class="group flex w-full items-center justify-center">
                                <img class="h-9 w-auto max-w-32 object-contain transition duration-300 ease-out group-hover:-translate-y-1 group-hover:scale-110 motion-reduce:transform-none sm:h-11 sm:max-w-36"
                                    src="{{ $partner->logo }}" alt="{{ $partner->name }}" loading="lazy" decoding="async"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/placeholder-image.svg') }}';this.classList.add('opacity-60','grayscale');">
                            </div>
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
