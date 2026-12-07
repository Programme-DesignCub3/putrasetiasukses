@props(['product'])

<article
    class="hover:shadow-top group relative flex h-full flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xl transition hover:-translate-y-1 lg:mix-blend-multiply lg:hover:[&>div]:translate-y-0">
    <a class="block" href="{{ route('products.show', $product) }}">
        <div class="shadow-top overflow-hidden rounded-2xl bg-zinc-100">
            <img class="aspect-video w-full object-cover transition duration-300 group-hover:scale-105"
                data-fallback="{{ asset('assets/placeholder-image.svg') }}" data-fallback-remove="object-cover"
                data-fallback-add="object-contain p-6" src="{{ $product->main_thumb_url }}"
                @if ($product->main_image_srcset) srcset="{{ $product->main_image_srcset }}" sizes="(min-width: 1024px) 20vw, (min-width: 640px) 45vw, 90vw" @endif
                alt="{{ $product->name }}" width="1600" height="900" loading="lazy" decoding="async"
                style="view-transition-name: product-image-{{ $product->id }}">
        </div>

        <div class="flex flex-1 flex-col p-4 sm:p-5">
            <h2 class="line-clamp-2 text-sm font-black leading-snug text-black sm:text-base lg:text-lg">
                {{ $product->name }}
            </h2>
            <p class="mt-2 line-clamp-2 min-h-[2.5rem] text-xs font-medium leading-relaxed text-zinc-600 sm:text-sm">
                {{ \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 90) }}
            </p>

            <p class="mt-auto pt-4 text-[11px] font-black uppercase tracking-wide text-zinc-500 sm:text-xs">
                Category: {{ $product->category_names }}
            </p>
        </div>
    </a>
</article>
