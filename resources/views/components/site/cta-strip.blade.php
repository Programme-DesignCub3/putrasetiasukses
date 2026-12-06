@props([
    'text' => null,
])

<div class="cta-strip clamp-[mt,10,24] clamp-[px,5,10] clamp-[py,8,12] relative overflow-hidden rounded-2xl bg-brand-red bg-[url(assets/cta-bg.webp)] bg-cover bg-center bg-no-repeat text-white shadow-xl ring-1 ring-black/10 bg-blend-multiply sm:bg-size-[150%]"
    x-data="scrollReveal">
    <img class="pointer-events-none absolute bottom-0 left-0 hidden w-52 sm:block lg:w-64" src="{{ asset('assets/cta-person.png') }}" alt="" aria-hidden="true" width="249" height="304" loading="lazy" decoding="async">
    <div class="relative flex flex-col gap-3 sm:min-h-28 sm:justify-center sm:pl-56 lg:pl-72">
        <p class="clamp-[text,lg,2xl] max-w-3xl font-black leading-tight">{!! $text ?? __('site.cta.strip-1') !!}</p>
        <p class="clamp-[text,sm,lg] max-w-2xl font-medium leading-relaxed text-white/90">{!! $text ?? __('site.cta.strip-2') !!}</p>
    </div>
</div>
