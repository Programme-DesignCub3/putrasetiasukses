@props(['title', 'headline', 'subheadline', 'image'])

<x-site.layout.container class="clamp-[px,3,8]">
    <div class="group relative clamp-[min-h,12rem,18rem] overflow-hidden rounded-2xl shadow-lg ring-1 ring-black/5">
        <div class="bg-brand-red absolute inset-0 bg-cover bg-center bg-blend-multiply transition-transform duration-700 ease-out group-hover:scale-105"
            style="background-image: url('{{ $image }}')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-black/10 to-transparent"></div>
        <div class="relative flex clamp-[min-h,12rem,18rem] flex-col items-center justify-center clamp-[px,4,10] clamp-[py,6,10] text-center text-white">
            @if (!empty($headline))
                <h1 class="clamp-[text,2xl,5xl] max-w-4xl font-black leading-tight">{{ $headline }}</h1>
            @endif
            @if (!empty($subheadline))
                <div class="font-body clamp-[text,sm,lg] mt-3 max-w-3xl font-medium leading-relaxed text-white/90">{!! $subheadline !!}</div>
            @endif
        </div>
    </div>
</x-site.layout.container>
