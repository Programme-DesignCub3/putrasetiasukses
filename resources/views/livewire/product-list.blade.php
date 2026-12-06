<div class="list-container" x-data
    x-on:category-selected.window="$nextTick(() => { $el.querySelector('[data-active-category]')?.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' }); $refs.productResults?.scrollIntoView({ block: 'start', behavior: 'smooth' }); })">
    @if (!$compact)
        <div class="relative flex-1">
            <input class="w-full bg-zinc-200 px-4 py-3 pr-10 text-sm font-semibold text-black placeholder-zinc-500"
                type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('products.search') }}">
            <x-lucide-search
                class="pointer-events-none absolute right-3 top-1/2 h-5 w-5 -translate-y-1/2 text-zinc-500" />
        </div>
    @endif

    <div class="{{ $compact ? '' : 'mt-4' }} category-slider-nav" data-category-slider>
        <x-site.slider-nav class="slider-nav-prev text-white! rounded-full bg-[#4a4181]" iconClass="size-6!"
            direction="prev" />
        <div class="category-slider-swiper swiper min-w-0 flex-1">
            <div class="swiper-wrapper items-center">
                <div class="swiper-slide w-fit!">
                    <button @class([
                        'rounded-full border px-4 py-2 text-sm font-semibold transition',
                        'bg-brand-red text-white' => $categorySlug === '',
                        'text-zinc-700 hover:bg-zinc-300 cursor-pointer' => $categorySlug !== '',
                    ]) @if ($categorySlug === '') data-active-category @endif
                        @if ($categorySlug !== '') wire:click="$set('categorySlug', '')" @endif>
                        {{ __('products.all_categories') }}
                    </button>
                </div>
                @foreach ($this->categories as $category)
                    <div class="swiper-slide w-fit!">
                        <button @class([
                            'border rounded-full px-4 py-2 text-sm font-semibold transition',
                            'bg-brand-red text-white' => $categorySlug == $category->slug,
                            ' text-zinc-700 hover:bg-zinc-300 cursor-pointer' =>
                                $categorySlug != $category->slug,
                        ]) @if ($categorySlug === $category->slug) data-active-category @endif
                            @if ($categorySlug !== $category->slug) wire:click="$set('categorySlug', '{{ $category->slug }}')" @endif>
                            {{ $category->name }}
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
        <x-site.slider-nav class="slider-nav-next text-white! rounded-full bg-[#4a4181]" iconClass="size-6!"
            direction="next" />
    </div>

    @php
        $selectedCategory = $this->selectedCategory;
        $activeCategoryIndex = $this->categories->search(fn ($category) => $category->slug === $categorySlug);
        $activeCategoryIndex = $activeCategoryIndex === false ? 0 : $activeCategoryIndex + 1;
    @endphp

    @if ($selectedCategory && filled($selectedCategory->description))
        <div class="mt-6 rounded-2xl border border-zinc-200 bg-zinc-50 p-5 sm:p-6">
            <h2 class="text-base font-black leading-tight text-black sm:text-lg">
                {{ $selectedCategory->name }}
            </h2>
            <div class="mt-2 text-sm font-medium leading-relaxed text-zinc-600 sm:text-base">
                @foreach (array_filter(preg_split('/\R+/', strip_tags($selectedCategory->description))) as $paragraph)
                    <p class="mb-3 last:mb-0">{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <div class="relative mt-6 scroll-mt-24" x-ref="productResults">
        <div class="absolute inset-0 z-10 hidden items-center justify-center bg-white/60" wire:loading.flex
            role="status" aria-label="Loading">
            <x-lucide-loader-circle
                class="text-brand-red h-8 w-8 animate-spin motion-reduce:[animation-duration:6s]" />
        </div>

        <div @class([
            'grid grid-cols-2 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3',
            'lg:grid-cols-5' => $compact,
        ]) wire:loading.class="opacity-50" x-data="staggerList" data-stagger-from="{{ $activeCategoryIndex }}"
            data-stagger-step="0.045">
            @forelse ($products as $product)
                <div wire:key="product-{{ $product->id }}">
                    <x-products.product-card :product="$product" />
                </div>
            @empty
                <p class="col-span-full mx-auto py-12 text-center text-base font-semibold text-zinc-500">
                    {{ __('products.no_results') }}
                </p>
            @endforelse
        </div>
    </div>

    @if ($compact)
        <div class="mt-8 text-center">
            <a class="bg-brand-red hover:bg-brand-red/90 inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-semibold text-white transition"
                href="{{ route('products.index') }}{{ $categorySlug ? '?category=' . $categorySlug : '' }}">
                {{ __('products.see_more') }}
                <x-lucide-arrow-right class="size-4" />
            </a>
        </div>
    @elseif ($products->hasPages())
        <div class="mt-10">
            {{ $products->onEachSide(1)->links() }}
        </div>
    @endif
</div>
