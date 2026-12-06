<section class="clamp-[mb,8,14]">
    <x-site.layout.container>
        <div
            class="flex flex-wrap items-center justify-between gap-5 rounded-2xl bg-white p-5 shadow-lg ring-1 ring-black/5 sm:gap-8 sm:p-8">
            <div class="min-w-0 max-w-md flex-1 basis-64">
                <h2 class="text-xl font-bold leading-tight text-brand-red sm:text-3xl">
                    {{ __('home.cta_title') }}
                </h2>
                <p class="mt-2 text-[13px] leading-relaxed text-zinc-700 sm:text-base">
                    {{ __('home.cta_text') }}
                </p>
            </div>

            <div class="ml-auto flex shrink-0 items-center">
                <a class="bg-brand-red hover:bg-brand-red-dark inline-flex min-h-12 items-center justify-between gap-3 rounded-lg px-4 py-3 text-sm font-bold leading-tight text-white transition sm:min-h-14 sm:min-w-52 sm:gap-4 sm:px-5 sm:text-lg"
                    href="{{ route('contact') }}">
                    <span>{!! str_replace(' ', '<br>', e(__('home.request_quotation'))) !!}</span>
                    <x-lucide-chevron-right class="size-5 shrink-0 sm:size-6" stroke-width="2.5" />
                </a>

                <a class="inline-flex min-h-14 items-center justify-center rounded-lg border-2 border-black px-6 py-3 text-lg font-bold leading-tight text-black transition hover:bg-black hover:text-white max-sm:hidden sm:ml-3"
                    href="{{ route('products.index') }}">
                    {{ __('home.explore_products') }}
                </a>
            </div>
        </div>
    </x-site.layout.container>
</section>
