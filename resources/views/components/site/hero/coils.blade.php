{{-- Hero ala client: teks rata kiri di atas foto, CTA merah 2 baris + chevron. --}}
@props([
    'image' => 'assets/home/hero-steel-1920.webp',
    'imageSmall' => 'assets/home/hero-steel-960.webp',
])

<x-site.layout.container class="max-w-368! clamp-[mt,2,4] clamp-[px,3,8]">
    <div class="relative flex clamp-[min-h,26rem,34rem] items-center overflow-hidden rounded-xl text-white">
        <img class="absolute inset-0 -z-10 size-full object-cover" src="{{ asset($image) }}"
            srcset="{{ asset($imageSmall) }} 960w, {{ asset($image) }} 1920w" sizes="100vw" width="1920"
            height="1080" loading="eager" fetchpriority="high" decoding="async" alt="">
        <div class="absolute inset-0 -z-10 bg-black/45 sm:bg-linear-to-r sm:from-black/70 sm:via-black/30 sm:to-transparent"></div>

        <div class="relative clamp-[px,5,22] clamp-[py,8,12] w-full max-w-4xl">
            <h1 class="text-[clamp(2.1rem,4vw,3.25rem)] max-w-2xl font-extrabold leading-[1.06] tracking-tight">
                Trusted Steel
                <br>Solutions Since <span class="text-brand-red-light">1993</span>
            </h1>
            <p class="font-body text-[clamp(0.95rem,1.4vw,1.2rem)] mt-3 max-w-xl font-semibold leading-snug text-white/95">
                Your Trusted Partner for Quality Steel Materials.
            </p>

            <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-stretch">
                <a class="bg-brand-red hover:bg-brand-red-dark text-[clamp(1.05rem,1.55vw,1.3rem)] inline-flex min-h-14 items-center justify-between gap-4 rounded-lg px-5 py-3 font-bold leading-tight transition sm:min-w-52"
                    href="{{ route('contact') }}">
                    <span>{!! str_replace(' ', '<br>', e(__('home.request_quotation'))) !!}</span>
                    <x-lucide-chevron-right class="size-6 shrink-0" stroke-width="2.5" />
                </a>

                <a class="text-[clamp(1.05rem,1.55vw,1.3rem)] inline-flex min-h-14 items-center justify-center rounded-xl border-2 border-white/90 px-6 py-3 font-bold leading-tight text-white transition hover:bg-white hover:text-black"
                    href="{{ route('products.index') }}">
                    {{ __('home.explore_products') }}
                </a>
            </div>
        </div>
    </div>
</x-site.layout.container>
