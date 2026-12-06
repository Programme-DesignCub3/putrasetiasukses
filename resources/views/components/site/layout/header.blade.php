<header>
    <div class="sticky top-0 z-40 bg-white">
        <x-site.header.note />
        <x-site.layout.container
            class="clamp-[py,5,7] max-w-384! mx-auto flex flex-col justify-between gap-4 px-4 md:flex-row lg:items-center lg:justify-between">
            <div class="flex w-full flex-col justify-start gap-4">
                <div class="flex flex-wrap items-center justify-between gap-20">
                    <div class="clamp-[gap,3,6] flex items-center">
                        <a class="clamp-[basis,12,20] shrink-0" href="{{ route('home') }}">
                            <x-site.logo />
                        </a>
                        <div class="flex flex-col uppercase">
                            <p class="clamp-[text,base,1.75rem] font-semibold">
                                PT PUTRA SETIA SUKSES BERSAMA
                            </p>
                            <p class="clamp-[text,xs,sm]">
                                {{ __('site.tagline') }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 flex grow gap-3 self-start">
                        <x-site.header.search />
                        <x-site.language-switcher />
                    </div>
                </div>
            </div>
        </x-site.layout.container>
    </div>

    <x-site.layout.container class="max-w-384! mx-auto px-4 pb-3">
        <x-site.header.nav />
    </x-site.layout.container>
</header>
