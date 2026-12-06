<?php

namespace App\Livewire;

use App\Models\ContactMessage;
use App\Rules\Recaptcha;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Throwable;

class ContactForm extends Component
{
    #[Validate(['required', 'string', 'max:255'])]
    public string $name = '';

    #[Validate(['nullable', 'string', 'max:255'])]
    public ?string $company = null;

    #[Validate(['required', 'string', 'max:50', 'regex:/^[0-9+\-\s().]{6,50}$/'])]
    public string $phone = '';

    #[Validate(['nullable', 'email', 'max:255'])]
    public ?string $email = null;

    #[Validate(['required', 'string', 'max:255'])]
    public string $subject = '';

    #[Validate(['required', 'string', 'max:5000'])]
    public string $message = '';

    public string $recaptchaToken = '';

    public string $website = '';

    public bool $success = false;

    public function submit(): void
    {
        $this->success = false;
        $this->resetValidation();

        if (filled($this->website)) {
            $this->resetForm();
            $this->success = true;

            return;
        }

        $this->name = trim($this->name);
        $this->company = filled($this->company) ? trim($this->company) : null;
        $this->phone = trim($this->phone);
        $this->email = filled($this->email) ? trim($this->email) : null;
        $this->subject = trim($this->subject);
        $this->message = trim($this->message);

        $this->validate();

        $rateLimitKey = 'contact-form:'.request()->ip();

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $this->addError('rate_limit', __('contact.too_many_requests', [
                'seconds' => RateLimiter::availableIn($rateLimitKey),
            ]));

            return;
        }

        $this->validateRecaptcha();

        if ($this->getErrorBag()->isNotEmpty()) {
            return;
        }

        RateLimiter::hit($rateLimitKey, 60);

        try {
            ContactMessage::query()->create([
                'name' => $this->name,
                'company' => $this->company,
                'phone' => $this->phone,
                'email' => $this->email,
                'subject' => $this->subject,
                'message' => $this->message,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            $this->addError('send', __('contact.send_failed'));

            return;
        }

        $this->resetForm();
        $this->success = true;
    }

    public function dismissStatus(): void
    {
        $this->success = false;
        $this->resetValidation();
    }

    protected function validateRecaptcha(): void
    {
        if (! config('services.recaptcha.site_key')) {
            return;
        }

        $rule = new Recaptcha;

        $rule->validate('recaptcha_token', $this->recaptchaToken, function (string $message): void {
            $this->addError('recaptcha', $message);
        });
    }

    private function resetForm(): void
    {
        $this->reset(['name', 'company', 'phone', 'email', 'subject', 'message', 'recaptchaToken', 'website']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
