@props(['article'])

<article
    class="group flex h-full w-full flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
    <a class="block overflow-hidden bg-zinc-100" href="{{ route('articles.show', $article) }}">
        <img class="aspect-4/3 w-full object-cover transition duration-300 group-hover:scale-105"
            data-fallback="{{ asset('assets/placeholder-image.svg') }}" data-fallback-remove="object-cover"
            data-fallback-add="object-contain p-8" src="{{ $article->image_thumb_url }}"
            @if ($article->image_srcset) srcset="{{ $article->image_srcset }}" sizes="(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw" @endif
            alt="{{ $article->title }}" width="1600" height="1200" loading="lazy" decoding="async"
            style="view-transition-name: article-image-{{ $article->id }}">
    </a>

    <div class="flex flex-1 flex-col gap-2 p-3 sm:p-5">
        <p class="text-brand-red-dark text-label font-black uppercase">
            {{ $article->category_names }}
        </p>

        <div class="flex flex-col gap-1">
            <h2 class="clamp-[text,xs,sm] font-black leading-tight text-black">
                {{ $article->title }}
            </h2>

            {{-- ! TODO: change to datetime published --}}
            {{-- <p class="text-label font-semibold text-zinc-500">
                {{ $article->client }}
            </p> --}}
        </div>

        <p class="text-label line-clamp-3 flex-1 font-medium leading-relaxed text-zinc-600">
            {{ $article->excerpt }}
        </p>

        <a class="bg-brand-red hover:bg-brand-red-dark text-label clamp-[mt,1,3] clamp-[px,4,6] clamp-[py,2,3] inline-flex items-center justify-center rounded-full font-black uppercase text-white transition"
            href="{{ route('articles.show', $article) }}">
            View Details
        </a>
    </div>
</article>
