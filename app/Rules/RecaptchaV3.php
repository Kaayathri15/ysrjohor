<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class RecaptchaV3 implements ValidationRule
{
    private string $expectedAction;
    private float $threshold;

    public function __construct(string $expectedAction = '', ?float $threshold = null)
    {
        $this->expectedAction = $expectedAction;
        $this->threshold = $threshold !== null ? (float) $threshold : (float) config('services.recaptcha.threshold', 0.5);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (config('services.recaptcha.bypass')) {
            return; // development bypass
        }

        $secret = (string) config('services.recaptcha.secret');
        $token = is_string($value) ? $value : '';
        if ($secret === '' || $token === '') {
            $fail('Recaptcha verification failed. Please try again.');
            return;
        }

        $http = Http::asForm();
        if (config('services.recaptcha.insecure')) {
            $http = $http->withoutVerifying();
        }

        try {
            $response = $http->timeout(8)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => request()->ip(),
            ]);

            if (!$response->ok()) {
                $fail('Recaptcha verification error. Please try again.');
                return;
            }

            $data = $response->json();
            $success = (bool) ($data['success'] ?? false);
            $score = isset($data['score']) ? (float) $data['score'] : null;
            $action = (string) ($data['action'] ?? '');

            if (!$success) {
                $fail('Recaptcha verification failed. Please try again.');
                return;
            }

            if ($this->expectedAction !== '' && $action !== '' && $action !== $this->expectedAction) {
                // treat as failure to be strict per requirement
                $fail('Recaptcha action mismatch. Please reload and try again.');
                return;
            }

            if ($score !== null && $score < $this->threshold) {
                $fail('Recaptcha score too low. Please try again.');
                return;
            }
        } catch (\Throwable $e) {
            $fail('Recaptcha verification error. Please try again.');
            return;
        }
    }
}


