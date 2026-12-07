@props(['partners' => collect()])

@if ($partners->isNotEmpty())
    <section class="clamp-[my,8,14]">
        <x-site.layout.container>
            <!-- Heading -->
            <x-site.section-heading class="text-black"
                titleClass="clamp-[text,lg,3xl]! uppercase text-brand-red font-bold tracking-tight" :title="__('home.partners_title')" />


            <!-- Logo Cloud -->
            <div class="flex flex-wrap items-center justify-center gap-2">
                @foreach ($partners as $partner)
                    <img class="clamp-[max-h,16,36] shrink" data-fallback="{{ asset('assets/placeholder-image.svg') }}"
                        data-fallback-add="opacity-60 grayscale" src="{{ $partner->logo }}" alt="{{ $partner->name }}"
                        loading="lazy" decoding="async" />
                @endforeach
            </div>
        </x-site.layout.container>
    </section>
@endif
