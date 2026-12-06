<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class RecaptchaService
{
    public function verify(string $token, ?string $ip = null): bool
    {
        $secret = config('services.recaptcha.secret_key');

        if (blank($secret)) {
            return blank(config('services.recaptcha.site_key'));
        }

        $payload = [
            'secret' => $secret,
            'response' => $token,
        ];

        if ($ip !== null) {
            $payload['remoteip'] = $ip;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://www.google.com/recaptcha/api/siteverify', $payload);
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        $body = $response->json();

        return (bool) ($body['success'] ?? false) && ($body['score'] ?? 0) >= 0.5;
    }
}
