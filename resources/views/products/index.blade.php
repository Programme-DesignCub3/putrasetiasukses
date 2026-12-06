@php
    $breadcrumbs = [
        ['name' => __('Home'), 'url' => route('home')],
        ['name' => __('Produk'), 'url' => route('products.index')],
    ];
@endphp

@push('schemas')
    <x-seo.breadcrumbs :items="$breadcrumbs" />
@endpush

<x-layouts.app active-section="products">
    <main>

        <x-site.layout.container class="clamp-[py,10,16]">
            <div class="max-w-3xl">
                <x-site.section-heading class="text-left!" titleClass="text-brand-red!" subtitleClass="text-black!"
                    :level="2" :title="__('products.title')" subtitle="{{ __('products.intro') }}" />
            </div>

            <div class="mt-6 rounded-2xl bg-white clamp-[p,4,8] shadow-lg ring-1 ring-black/5">
                <livewire:product-list />
            </div>
        </x-site.layout.container>

        <x-site.layout.container class="clamp-[pb,56px,72px]">
            @php
                $faqSchema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => array_map(
                        fn($faq) => [
                            '@type' => 'Question',
                            'name' => $faq['question'],
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $faq['answer'],
                            ],
                        ],
                        $faqs,
                    ),
                ];
            @endphp
            <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

            <x-site.section-heading :title="__('products.faq_title')" />
            <div class="mt-10">
                <x-faq.accordion :faqs="$faqs" />
            </div>
        </x-site.layout.container>
    </main>
</x-layouts.app>
