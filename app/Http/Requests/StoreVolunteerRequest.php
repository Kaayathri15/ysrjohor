<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Validator;

class StoreVolunteerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // ================= BASIC =================
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:volunteers,email'],
            'phone_no' => ['required', 'string', 'max:20'],
            'gender' => ['required', 'in:Male,Female'],
            'availability' => ['required', 'string'],

            // ================= ADDRESS =================
            'address_1' => ['required', 'string'],
            'postcode' => ['required', 'string', 'max:10'],
            'district' => ['required', 'string'],

            // ================= HEALTH =================
            'has_physical_disability' => ['required', 'boolean'],
            'disability_details' => ['nullable', 'string'],

            // ================= EMPLOYMENT =================
            'employment_status' => ['required', 'string'],
            'other_employment_status' => ['nullable', 'string'],

            // ================= EMERGENCY =================
            'emergency_name' => ['required', 'string'],
            'emergency_phone' => ['required', 'string'],
            'emergency_relationship' => ['required', 'string'],

            // ================= PREFERENCES =================
            'areas_of_interest' => ['required', 'array', 'min:1'],
            'areas_of_interest.*' => ['string'],

            'skills' => ['required', 'array', 'min:1'],
            'skills.*' => ['string'],

            'other_interests' => ['nullable', 'string'],
            'other_skills' => ['nullable', 'string'],
            'job_title' => [
                'nullable',
                'required_if:employment_status,Employee',
                'string',
                'max:255'
            ],
            'company' => [
                'nullable',
                'required_if:employment_status,Employee',
                'string',
                'max:255'
            ],
            // ================= CAPTCHA =================
            'recaptcha_token' => ['required', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {

            $token = $this->input('recaptcha_token');

            if (empty($token)) {
                $validator->errors()->add('recaptcha_token', 'Captcha is required.');
                return;
            }

            try {
                $response = Http::asForm()->post(
                    'https://www.google.com/recaptcha/api/siteverify',
                    [
                        'secret' => config('services.recaptcha.secret'),
                        'response' => $token,
                        'remoteip' => $this->ip(),
                    ]
                );

                $result = $response->json();

                $isValid = ($result['success'] ?? false)
                    && ($result['score'] ?? 0) >= 0.5
                    && ($result['action'] ?? '') === 'volunteer_form';

                if (!$isValid) {
                    $validator->errors()->add('recaptcha_token', 'Captcha verification failed.');
                }
            } catch (\Throwable $e) {
                $validator->errors()->add('recaptcha_token', 'Captcha service unavailable.');
            }
        });
    }

    /**
     * Optional: Normalize data before validation
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'has_physical_disability' => filter_var(
                $this->input('has_physical_disability'),
                FILTER_VALIDATE_BOOLEAN
            ),
        ]);
    }
}
