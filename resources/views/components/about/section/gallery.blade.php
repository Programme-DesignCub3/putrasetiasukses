@props(['data'])

@php
    $aboutGallery = collect($data)
        ->map(fn($url) => ['url' => Storage::url($url), 'alt' => 'Galeri material baja'])
        ->values();

    $aboutGalleryJson = Illuminate\Support\Js::from($aboutGallery);
    $slides = $aboutGallery->chunk(8)->values();
@endphp

<div class="clamp-[gap,6,10] grid grid-cols-1 md:grid-cols-[1fr_35%] md:content-center md:items-center"
    x-data="aboutGallery({ images: {{ $aboutGalleryJson }} })">


    {{-- <div class="text-brand-red uppercase">
        <h2 class="clamp-[text,2xl,4xl] font-bold">Our Gallery</h2>
        <p class="clamp-[text,sm,xl]">More Than Steel, We Deliver Confidence</p>
    </div> --}}

    <x-site.section-heading class="text-brand-red text-left!" :title="__('home.gallery_title')"
        :subtitle="__('home.gallery_subtitle')" titleClass="uppercase text-brand-red!"
        subtitleClass="text-black!" />

    <div class="about-gallery-nav relative md:clamp-[mr,0,24]">
        <div class="gallery-slider swiper relative px-10 sm:px-12 md:px-0">
            <div class="swiper-wrapper">
                @foreach ($slides as $slideImages)
                    <div class="swiper-slide">
                        <div class="grid grid-cols-[minmax(0,2fr)_repeat(4,minmax(0,1fr))] grid-rows-2 gap-1.5 sm:gap-2 md:grid-cols-4 md:grid-rows-none">
                            @foreach ($slideImages as $image)
                                @php $globalIndex = $loop->parent->iteration * 8 - 8 + $loop->iteration - 1; @endphp
                                <button @class([
                                    'cursor-pointer overflow-clip rounded-xl',
                                    'row-span-2 md:row-span-1' => $loop->first,
                                ]) type="button" @click="open({{ $globalIndex }})">
                                    <img class="{{ $loop->first ? 'h-full min-h-0 md:aspect-square md:h-auto' : 'aspect-square' }} w-full bg-zinc-100 object-cover" src="{{ $image['url'] }}"
                                        alt="{{ $image['alt'] }}" width="900" height="900" loading="lazy" decoding="async"
                                        data-fallback="{{ asset('assets/placeholder-image.svg') }}" data-fallback-remove="object-cover" data-fallback-add="object-contain p-4">
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <x-site.slider-nav class="slider-nav-prev left-0 rounded-full bg-white/85 shadow-md md:clamp-[left,-8,-12,@md]" direction="prev" />
        <x-site.slider-nav class="slider-nav-next right-0 rounded-full bg-white/85 shadow-md md:clamp-[right,-8,-12,@md]" direction="next" />

        <div class="about-lb-overlay fixed inset-0 z-50 flex items-center justify-center bg-black/80" x-show="isOpen && currentImage"
            x-cloak role="dialog" aria-modal="true" aria-label="{{ __('site.gallery') }}"
            x-effect="document.body.classList.toggle('overflow-hidden', isOpen)"
            @keydown.escape.window="close()" @keydown.arrow-right.window="next()" @keydown.arrow-left.window="prev()"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click.self="close">
            <div class="z-1 relative flex max-h-[90vh] max-w-[95vw] items-center justify-center">
                <button
                    class="absolute -right-3 -top-3 z-10 flex size-9 items-center justify-center rounded-full bg-white text-gray-800 shadow-lg hover:bg-gray-100"
                    type="button" @click="close" aria-label="{{ __('site.close') }}">
                    <x-lucide-x class="size-4" stroke-width="3" />
                </button>
                <img class="about-lb-image max-h-[90vh] max-w-[95vw] rounded object-contain drop-shadow-2xl"
                    x-bind:src="currentImage?.url" x-bind:alt="currentImage?.alt" width="1600" height="1200" decoding="async" x-show="currentImage"
                    data-fallback="{{ asset('assets/placeholder-image.svg') }}">
            </div>
            <template x-if="images.length > 1">
                <div class="absolute bottom-4 left-1/2 z-10 flex -translate-x-1/2 gap-2">
                    <template x-for="(image, i) in images" :key="i">
                        <button class="size-2.5 rounded-full transition"
                            x-bind:class="i === currentIndex ? 'bg-white' : 'bg-white/40'" type="button"
                            @click="goTo(i)"></button>
                    </template>
                </div>
            </template>
            <template x-if="images.length > 1">
                <button
                    class="absolute left-4 top-1/2 z-10 flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-gray-800 shadow-lg hover:bg-white"
                    type="button" @click="prev" aria-label="{{ __('site.slider.prev') }}">
                    <x-lucide-chevron-left class="size-6" stroke-width="2.5" />
                </button>
            </template>
            <template x-if="images.length > 1">
                <button
                    class="absolute right-4 top-1/2 z-10 flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-gray-800 shadow-lg hover:bg-white"
                    type="button" @click="next" aria-label="{{ __('site.slider.next') }}">
                    <x-lucide-chevron-right class="size-6" stroke-width="2.5" />
                </button>
            </template>
        </div>
    </div>
</div>
