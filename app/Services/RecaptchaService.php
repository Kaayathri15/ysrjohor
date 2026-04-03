<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class RecaptchaService
{
    private string $secretKey;

    public function __construct(?string $secretKey = null)
    {
        $this->secretKey = $secretKey ?? (string) config('services.recaptcha.secret');
    }

    /**
     * reCAPTCHA v2 verification (legacy)
     */
    public function verify(?string $token, ?string $ipAddress = null): bool
    {
        // Local dev bypass if explicitly enabled
        if (config('services.recaptcha.bypass')) {
            \Log::warning('Recaptcha bypassed via config (development only)');
            return true;
        }
        if (empty($this->secretKey) || empty($token)) {
            return false;
        }

        $http = Http::asForm();
        // Local troubleshooting: allow insecure for environments where CA bundle is missing
        if (config('services.recaptcha.insecure')) {
            $http = $http->withoutVerifying();
        }

        try {
            $endpoints = [
                'https://www.google.com/recaptcha/api/siteverify',
                'https://www.recaptcha.net/recaptcha/api/siteverify',
            ];
            $response = null;
            foreach ($endpoints as $endpoint) {
                try {
                    $response = $http->timeout(8)->post($endpoint, [
                        'secret' => $this->secretKey,
                        'response' => $token,
                        'remoteip' => $ipAddress,
                    ]);
                    if ($response->ok()) {
                        break;
                    }
                    \Log::warning('Recaptcha HTTP error', [ 'endpoint' => $endpoint, 'status' => $response->status() ]);
                } catch (\Throwable $e) {
                    \Log::warning('Recaptcha HTTP exception', [ 'endpoint' => $endpoint, 'message' => $e->getMessage() ]);
                }
            }

            if (!$response || !$response->ok()) {
                \Log::warning('Recaptcha HTTP error', [
                    'status' => (is_object($response) && method_exists($response, 'status')) ? $response->status() : null,
                ]);
                return false;
            }

            $data = $response->json();
            if (!($data['success'] ?? false)) {
                \Log::info('Recaptcha verification failed', [
                    'error_codes' => $data['error-codes'] ?? null,
                ]);
            }
            return (bool) ($data['success'] ?? false);
        } catch (\Throwable $e) {
            \Log::error('Recaptcha exception', [
                'message' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * reCAPTCHA v3 verification with score and action
     * @return array{success: bool, score?: float, action?: string, message?: string}
     */
    public function verifyV3(?string $token, string $expectedAction, ?string $ipAddress = null): array
    {
        if (config('services.recaptcha.bypass')) {
            \Log::warning('Recaptcha bypassed via config (development only)');
            return ['success' => true, 'score' => 0.9, 'action' => $expectedAction];
        }

        if (empty($this->secretKey) || empty($token)) {
            return ['success' => false, 'message' => 'Missing recaptcha token'];
        }

        $http = Http::asForm();
        if (config('services.recaptcha.insecure')) {
            $http = $http->withoutVerifying();
        }

        try {
            $endpoints = [
                'https://www.google.com/recaptcha/api/siteverify',
                'https://www.recaptcha.net/recaptcha/api/siteverify',
            ];
            $response = null;
            foreach ($endpoints as $endpoint) {
                try {
                    $response = $http->timeout(8)->post($endpoint, [
                        'secret' => $this->secretKey,
                        'response' => $token,
                        'remoteip' => $ipAddress,
                    ]);
                    if ($response->ok()) {
                        break;
                    }
                    \Log::warning('Recaptcha HTTP error (v3)', [ 'endpoint' => $endpoint, 'status' => $response->status() ]);
                } catch (\Throwable $e) {
                    \Log::warning('Recaptcha HTTP exception (v3)', [ 'endpoint' => $endpoint, 'message' => $e->getMessage() ]);
                }
            }

            if (!$response || !$response->ok()) {
                \Log::warning('Recaptcha HTTP error (v3)', [
                    'status' => (is_object($response) && method_exists($response, 'status')) ? $response->status() : null,
                ]);
                return ['success' => false, 'message' => 'Recaptcha HTTP error'];
            }

            $data = $response->json();
            $success = (bool) ($data['success'] ?? false);
            $score = isset($data['score']) ? (float) $data['score'] : null;
            $action = (string) ($data['action'] ?? '');
            \Log::info('Recaptcha v3 response', [
                'success' => $success,
                'score' => $score,
                'action' => $action,
                'expected_action' => $expectedAction,
            ]);
            $threshold = (float) config('services.recaptcha.threshold', 0.5);

            if (!$success) {
                \Log::info('Recaptcha v3 failed', [
                    'error_codes' => $data['error-codes'] ?? null,
                ]);
                return ['success' => false, 'message' => 'Recaptcha verification failed'];
            }

            if ($action !== '' && $expectedAction !== '' && $action !== $expectedAction) {
                // Don't fail hard; log and continue to evaluate score
                \Log::warning('Recaptcha v3 action mismatch', [
                    'got' => $action,
                    'expected' => $expectedAction,
                ]);
            }

            if ($score !== null && $score < $threshold) {
                return ['success' => false, 'message' => 'Recaptcha score too low'];
            }

            return ['success' => true, 'score' => $score, 'action' => $action];
        } catch (\Throwable $e) {
            \Log::error('Recaptcha exception (v3)', [
                'message' => $e->getMessage(),
            ]);
            return ['success' => false, 'message' => 'Recaptcha exception'];
        }
    }
}


