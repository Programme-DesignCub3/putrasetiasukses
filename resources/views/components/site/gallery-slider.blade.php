@props([
    'images' => [],
    'name' => '',
    'firstImageTransitionName' => null,
])

<section data-gallery {{ $attributes->merge(['class' => 'max-lg:max-w-[95vw]']) }}>
    <div class="gallery-main swiper">
        <div class="swiper-wrapper">
            @foreach ($images as $image)
                <div class="swiper-slide">
                    <button class="w-full cursor-pointer" type="button"
                        @click="open($el.firstElementChild, {{ $loop->index }})">
                        <img class="aspect-4/3 w-full bg-zinc-100 object-cover" src="{{ $image['url'] }}"
                            alt="{{ $image['alt'] ?? $name }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                            decoding="async" @if ($loop->first) fetchpriority="high" @endif
                            onerror="this.onerror=null;this.src='{{ asset('assets/placeholder-image.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-8');"
                            @style([
                                'view-transition-name: ' . $firstImageTransitionName => $loop->first && $firstImageTransitionName,
                            ])>
                    </button>
                </div>
            @endforeach
        </div>

        @if (count($images) > 1)
            <x-site.slider-nav class="slider-nav-prev" direction="prev" />
            <x-site.slider-nav class="slider-nav-next" direction="next" />
            <div class="gallery-pagination"></div>
        @endif
    </div>

    @if (count($images) > 1)
        <div class="gallery-thumbs swiper mt-5">
            <div class="swiper-wrapper">
                @foreach ($images as $image)
                    <div class="swiper-slide">
                        <button class="gallery-thumb" type="button">
                            <img class="aspect-video w-full bg-zinc-100 object-cover" src="{{ $image['thumb'] ?? $image['url'] }}"
                                alt="{{ $image['alt'] ?? $name }}" loading="lazy" decoding="async"
                                onerror="this.onerror=null;this.src='{{ asset('assets/placeholder-image.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-2');">
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        @foreach ($images as $image)
            <img class="mt-5 aspect-video w-full max-w-48 bg-zinc-100 object-cover" src="{{ $image['thumb'] ?? $image['url'] }}"
                alt="{{ $image['alt'] ?? $name }}" loading="lazy" decoding="async"
                onerror="this.onerror=null;this.src='{{ asset('assets/placeholder-image.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-2');">
        @endforeach
    @endif
</section>
