<footer class="bg-black text-white">
    <x-site.layout.container class="clamp-[py,10,16]">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_1fr] lg:gap-16">
            <div>
                <div class="flex items-center gap-3">
                    <img class="size-10 shrink-0 object-contain sm:size-12" src="{{ asset('assets/logo-simbol-stroke.png') }}"
                        alt="{{ __('site.company_name') }}" width="640" height="640" loading="lazy" decoding="async">
                    <p class="clamp-[text,base,2xl] font-bold uppercase leading-tight">{{ __('site.company_name') }}</p>
                </div>

                <p class="clamp-[text,xs,sm] mt-4 max-w-2xl leading-relaxed text-white/80">
                    {{ __('site.footer_about') }}
                </p>

                @php
                    $socialLinks = safe_db_config('website.social_links', []);

                    $socials = collect([
                        ['key' => 'facebook', 'label' => 'Facebook', 'url' => $socialLinks['facebook'] ?? null, 'show' => $socialLinks['facebook_show'] ?? true],
                        ['key' => 'tiktok', 'label' => 'TikTok', 'url' => $socialLinks['tiktok'] ?? null, 'show' => $socialLinks['tiktok_show'] ?? true],
                        ['key' => 'instagram', 'label' => 'Instagram', 'url' => $socialLinks['instagram'] ?? null, 'show' => true],
                        ['key' => 'youtube', 'label' => 'YouTube', 'url' => $socialLinks['youtube'] ?? null, 'show' => $socialLinks['youtube_show'] ?? true],
                    ])
                        ->filter(fn (array $social): bool => $social['show'] && filled($social['url']))
                        ->values();

                    $footerWhatsapp = filled($socialLinks['footer_whatsapp'] ?? null)
                        && ($socialLinks['footer_whatsapp_show'] ?? true)
                        ? 'https://wa.me/'.$socialLinks['footer_whatsapp']
                        : null;
                @endphp

                @if ($socials->isNotEmpty() || $footerWhatsapp)
                    <div class="mt-5 flex flex-wrap items-center gap-4 text-white [&_svg]:size-5">
                        @foreach ($socials as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener"
                                aria-label="{{ $social['label'] }}">
                                <x-dynamic-component :component="'icons.'.$social['key']" />
                            </a>
                        @endforeach

                        @if ($footerWhatsapp)
                            <a href="{{ $footerWhatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp">
                                <x-icons.whatsapp />
                            </a>
                        @endif
                    </div>
                @endif

                <h2 class="mt-8 text-sm font-bold uppercase tracking-wide sm:text-base">{{ __('contact.title') }}</h2>

                <div class="mt-4 flex flex-col gap-3">
                    @if (__('site.head_office_address'))
                        <p class="flex items-start gap-3">
                            <span
                                class="flex size-6 shrink-0 items-center justify-center rounded-full bg-white text-black">
                                <x-lucide-map-pin class="size-3.5" stroke-width="2.5" />
                            </span>
                            <span class="clamp-[text,xs,sm] leading-relaxed text-white/85">
                                {{ __('site.head_office_label') }} {{ __('site.head_office_address') }}
                            </span>
                        </p>
                    @endif

                    @if (__('site.warehouse_address'))
                        <p class="flex items-start gap-3">
                            <span
                                class="flex size-6 shrink-0 items-center justify-center rounded-full bg-white text-black">
                                <x-lucide-map-pin class="size-3.5" stroke-width="2.5" />
                            </span>
                            <span class="clamp-[text,xs,sm] leading-relaxed text-white/85">
                                {{ __('site.warehouse_label') }} {{ __('site.warehouse_address') }}
                            </span>
                        </p>
                    @endif

                    @if (__('site.email'))
                        <p class="flex items-start gap-3">
                            <span
                                class="flex size-6 shrink-0 items-center justify-center rounded-full bg-white text-black">
                                <x-lucide-mail class="size-3.5" stroke-width="2.5" />
                            </span>
                            <a class="clamp-[text,xs,sm] leading-relaxed text-white/85 hover:text-white"
                                href="mailto:{{ __('site.email') }}">{{ __('site.email') }}</a>
                        </p>
                    @endif

                    @foreach (safe_db_config('website.footer_phones', []) as $phone)
                        <p class="flex items-start gap-3">
                            <span
                                class="flex size-6 shrink-0 items-center justify-center rounded-full bg-white text-black">
                                <x-lucide-phone class="size-3.5" stroke-width="2.5" />
                            </span>
                            <span class="clamp-[text,xs,sm] leading-relaxed text-white/85">
                                {{ $phone['number'] }}
                                @if ($phone['label'])
                                    ({{ $phone['label'] }})
                                @endif
                            </span>
                        </p>
                    @endforeach

                    @if (__('site.website_url'))
                        <p class="flex items-start gap-3">
                            <span
                                class="flex size-6 shrink-0 items-center justify-center rounded-full bg-white text-black">
                                <x-lucide-globe class="size-3.5" stroke-width="2.5" />
                            </span>
                            <span class="clamp-[text,xs,sm] leading-relaxed text-white/85">{{ __('site.website_url') }}</span>
                        </p>
                    @endif
                </div>
            </div>

            <div>
                <h2 class="text-center text-sm font-bold uppercase tracking-wide sm:text-base">
                    {{ __('site.our_location') }}</h2>

                <div class="relative mt-4">
                    <iframe class="aspect-[16/10] w-full"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.3821013320644!2d106.55837057499024!3d-6.213233293774708!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fe6d1e627e3d%3A0x6fe2d78a5b670e17!2skomplek%20Pergudangan%20Dan%20Industri%20PKT%20Bitung%20Curug%20Tangerang!5e0!3m2!1sen!2sid!4v1787890821025!5m2!1sen!2sid"
                        style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>

                    <a class="absolute left-2 top-2 inline-flex items-center gap-1 rounded bg-white px-2 py-1 text-xs font-bold text-[#1a73e8] shadow"
                        href="https://www.google.com/maps/search/?api=1&query=komplek+Pergudangan+Dan+Industri+PKT+Bitung+Curug+Tangerang"
                        target="_blank" rel="noopener">
                        {{ __('site.open_in_maps') }}
                        <x-lucide-external-link class="size-3.5" stroke-width="2.5" />
                    </a>
                </div>
            </div>
        </div>
    </x-site.layout.container>
</footer>
