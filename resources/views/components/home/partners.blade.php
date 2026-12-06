@props(['partners' => collect()])

@if ($partners->isNotEmpty())
    <section class="clamp-[my,8,14]">
        <x-site.layout.container>
            <x-site.section-heading class="text-black" titleClass="clamp-[text,lg,3xl]! uppercase text-brand-red font-bold tracking-tight"
                :title="__('home.partners_title')" />

            <div
                class="mx-auto grid max-w-6xl grid-cols-3 items-center justify-items-center gap-x-4 gap-y-6 sm:grid-cols-4 sm:gap-x-6 sm:gap-y-8 lg:grid-cols-8 lg:gap-x-8">
                @foreach ($partners as $partner)
                    <img class="h-8 w-auto max-w-full object-contain opacity-90 transition duration-300 hover:opacity-100 sm:h-10 lg:h-11"
                        data-fallback="{{ asset('assets/placeholder-image.svg') }}"
                        data-fallback-add="opacity-60 grayscale" src="{{ $partner->logo }}"
                        alt="{{ $partner->name }}" width="200" height="80" loading="lazy" decoding="async">
                @endforeach
            </div>
        </x-site.layout.container>
    </section>
@endif
