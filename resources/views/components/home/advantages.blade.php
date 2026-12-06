@props(['items' => []])

<section class="clamp-[my,8,14] max-sm:bg-zinc-50 max-sm:py-8">
    <x-site.layout.container>
        <x-site.section-heading class="text-black" titleClass="clamp-[text,lg,3xl]! uppercase text-brand-red font-bold tracking-tight" subtitleClass="clamp-[text,xs,base] text-zinc-500 font-medium"
            :title="__('home.advantages_title')" :subtitle="__('home.advantages_subtitle')" />

        <div
            class="clamp-[px,4,8] clamp-[py,6,8] rounded-2xl bg-white shadow-lg ring-1 ring-black/5 max-sm:bg-transparent max-sm:p-0 max-sm:shadow-none max-sm:ring-0">
            <div class="grid gap-6 max-sm:gap-7 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($items as $item)
                    <x-home.advantage-card :icon="$item['icon']" :title="$item['title']" :copy="$item['copy']" />
                @endforeach
            </div>
        </div>
    </x-site.layout.container>
</section>
