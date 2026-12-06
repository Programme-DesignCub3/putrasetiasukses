@php
    $breadcrumbs = [
        ['name' => __('Home'), 'url' => route('home')],
        ['name' => __('Kontak'), 'url' => route('contact')],
    ];
@endphp

@push('schemas')
    <x-seo.breadcrumbs :items="$breadcrumbs" />
@endpush

<x-layouts.app active-section="contact">
    <main>
        {{-- <x-site.layout.page-hero :title="__('contact.title')" :image="asset('assets/contact-hero.png')" /> --}}

        <x-site.layout.container class="clamp-[py,10,14]">
            <x-site.section-heading :level="2" :title="__('contact.message_title')" titleClass="text-brand-red!" />

            <div class="mt-6 rounded-2xl bg-white p-4 shadow-md ring-1 ring-black/5 sm:p-6 lg:p-8">
                <livewire:contact-form />
            </div>
        </x-site.layout.container>

        <x-site.layout.container class="clamp-[pb,10,14]">
            <x-site.section-heading :title="__('contact.locations')" titleClass="text-brand-red!" />

            <div class="mt-8 grid gap-4 md:grid-cols-2">
                <x-contact.location-card label="Head Office" :address="__('site.head_office_address')" />
                <x-contact.location-card label="Warehouse" :address="__('site.warehouse_address')" />
            </div>
        </x-site.layout.container>

        <x-site.layout.container class="pb-16">
            <x-site.cta-strip />
        </x-site.layout.container>
    </main>
</x-layouts.app>
