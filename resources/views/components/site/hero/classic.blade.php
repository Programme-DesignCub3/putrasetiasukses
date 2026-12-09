{{-- Hero klasik: konten rata kiri, kontainer di tengah section. --}}
<x-site.layout.container class="max-w-368! clamp-[mt,2,4] clamp-[px,3,8]">
    <div
        class="clamp-[min-h,22rem,34rem] clamp-[rounded,1.5rem,2rem] grid place-items-center overflow-hidden bg-black/55 bg-[url(/assets/home/hero-steel-1920.webp)] bg-cover bg-center text-white bg-blend-multiply">
        <div class="clamp-[p,5,10] mx-auto w-full max-w-4xl">
            <h1 class="clamp-[text,2rem,5xl] max-w-3xl font-black leading-[0.98]">
                Trusted Steel
                <br>Solution Since <span class="text-brand-red-light">1993</span>
            </h1>
            <p class="font-body clamp-[text,sm,xl] mt-4 max-w-2xl font-medium leading-relaxed text-white/90">
                Your Trusted Partner for Quality Steel Materials
            </p>

            <div class="clamp-[mt,5,8] flex flex-col gap-3 sm:flex-row sm:items-center">
                <a class="bg-brand-red hover:bg-brand-red-dark clamp-[px,5,7] clamp-[py,3,4] clamp-[text,sm,lg] inline-flex items-center justify-center gap-3 rounded-2xl font-bold transition"
                    href="{{ route('contact') }}">
                    <span>{{ __('home.request_quotation') }}</span>
                    <x-lucide-arrow-right class="size-5 shrink-0" />
                </a>

                <a class="clamp-[px,5,7] clamp-[py,3,4] clamp-[text,sm,lg] inline-flex items-center justify-center rounded-2xl border-2 border-white/90 font-semibold text-white transition hover:bg-white hover:text-black"
                    href="{{ route('products.index') }}">
                    {{ __('home.explore_products') }}
                </a>
            </div>
        </div>
    </div>
</x-site.layout.container>
