@props(['product'])

<article
    class="hover:shadow-top group relative flex h-full flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-xl transition hover:-translate-y-1 lg:mix-blend-multiply lg:hover:[&>div]:translate-y-0">
    <a class="block" href="{{ route('products.show', $product) }}">
        <div class="shadow-top overflow-hidden rounded-2xl bg-zinc-100">
            <img class="aspect-video w-full object-cover transition duration-300 group-hover:scale-105"
                src="{{ $product->main_thumb_url }}" alt="{{ $product->name }}" loading="lazy" decoding="async"
                onerror="this.onerror=null;this.src='{{ asset('assets/placeholder-image.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','p-6');"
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
                {{ $product->category_names }}
            </p>
        </div>
    </a>
</article>
