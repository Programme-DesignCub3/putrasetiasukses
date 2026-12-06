<div>
    @if ($success)
        <div class="mb-6 flex items-start justify-between gap-4 rounded-md bg-green-600 px-5 py-3 font-bold text-white"
            role="status" aria-live="polite">
            <span>{{ __('contact.success') }}</span>
            <button class="shrink-0 text-xl leading-none" type="button" wire:click="dismissStatus"
                aria-label="{{ __('site.close') }}">&times;</button>
        </div>
    @endif

    @if ($errors->has('rate_limit') || $errors->has('send') || $errors->has('recaptcha'))
        <div class="mb-6 flex items-start justify-between gap-4 rounded-md bg-red-100 px-4 py-3 text-sm font-semibold text-red-700">
            <span role="alert" aria-live="assertive">
                {{ $errors->first('rate_limit') ?: $errors->first('send') ?: $errors->first('recaptcha') }}
            </span>
            <button class="shrink-0 text-xl leading-none" type="button" wire:click="dismissStatus"
                aria-label="{{ __('site.close') }}">&times;</button>
        </div>
    @endif

    <form class="mt-6 grid gap-5 sm:grid-cols-3" wire:submit="submit" x-data="{
        recaptchaToken: '',
        async handleSubmit() {
            @if (config('services.recaptcha.site_key')) try {
                        this.recaptchaToken = await grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', { action: 'submit' });
                        await $wire.set('recaptchaToken', this.recaptchaToken);
                    } catch {
                        //
                    } @endif
            await $wire.submit();
        }
    }"
        @submit.prevent="handleSubmit">
        <div class="absolute -left-[9999px]" aria-hidden="true">
            <label for="contact-website">Website</label>
            <input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off"
                wire:model="website">
        </div>

        <x-contact.form-input name="name" :label="__('contact.name')" required autocomplete="name" wire:model.live.blur="name" />
        <x-contact.form-input name="company" :label="__('contact.company')" autocomplete="organization" wire:model.live.blur="company" />
        <x-contact.form-input name="phone" type="tel" :label="__('contact.phone')" required autocomplete="tel" wire:model.live.blur="phone" />
        <x-contact.form-input name="email" type="email" :label="__('contact.email')" autocomplete="email" wire:model.live.blur="email" />
        <x-contact.form-input name="subject" :label="__('contact.subject')" col-span="sm:col-span-2" required
            wire:model.live.blur="subject" />
        <x-contact.form-textarea name="message" :label="__('contact.message')" :rows="6" col-span="sm:col-span-3"
            required wire:model.live.blur="message" />

        <div class="text-white">
            <button
                class="bg-brand-red hover:bg-brand-red-dark rounded-full px-12 py-3 text-xl font-black transition disabled:opacity-50"
                type="submit" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit">{{ __('contact.send') }}</span>
                <span wire:loading wire:target="submit">...</span>
            </button>
        </div>
    </form>

    @if (config('services.recaptcha.site_key'))
        <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
    @endif
</div>
