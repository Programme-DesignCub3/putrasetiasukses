@php
    $navigation = [
        ['label' => __('site.navigation.home'), 'key' => 'home', 'url' => route('home')],
        ['label' => __('site.navigation.about'), 'key' => 'about', 'url' => route('about')],
        ['label' => __('site.navigation.products'), 'key' => 'products.*', 'url' => route('products.index')],
        ['label' => __('site.navigation.projects'), 'key' => 'projects.*', 'url' => route('projects.index')],
        ['label' => __('site.navigation.articles'), 'key' => 'articles.*', 'url' => route('articles.index')],
        ['label' => __('site.navigation.contact'), 'key' => 'contact', 'url' => route('contact')],
        ['label' => __('site.navigation.search'), 'key' => 'search', 'url' => route('search')],
    ];
@endphp

{{-- ? desktop nav --}}
<nav class="hidden overflow-hidden border-y-[.5px] border-black/15 py-2 text-sm xl:block" aria-label="Navigasi utama">
    <div class="flex bg-white">
        @foreach ($navigation as $item)
            <div class="hover:[&_div.absolute]:block">
                <a @class([
                    'hover:bg-brand-ink hover:text-white min-w-max max-w-50 flex justify-center items-center flex-1 clamp-[py,0,4] text-center  uppercase transition clamp-[px,3,8]',
                    'bg-brand-ink text-white' => request()->routeIs('*.' . $item['key']),
                ]) href="{{ $item['url'] }}">
                    {{ $item['label'] }}
                </a>
            </div>
        @endforeach
    </div>
</nav>
