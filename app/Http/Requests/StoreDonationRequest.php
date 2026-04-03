<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Rules\RecaptchaV3;

class StoreDonationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Allow all users to make donations
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Honeypot field - should be empty (not included in validation, handled in prepareForValidation)
            
            // Personal Information
            'first_name' => ['required', 'string', 'max:255', 'min:2', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
            'last_name' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z\s\-\'\.]*$/'],
            'email' => ['required', 'email:rfc,dns', 'max:255', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[\+]?[0-9\s\-\(\)]+$/'],
            
            // Donation Information
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'donation_type' => ['required', 'string', Rule::in(['one_time', 'recurring'])],
            'payment_method' => ['required', 'string', Rule::in(['test', 'offline', 'credit'])],
            'payment_code' => ['nullable', 'string', Rule::in(['CC', 'AFBB', 'AGRB', 'ALBB', 'AMBB', 'BIBB', 'BKRB', 'BMMB', 'BSNB', 'CIMB', 'HLBB', 'HSBC', 'KFHB', 'MYBB', 'MYBB2E', 'OCBC', 'PUBB', 'RHBB', 'SCBB', 'UOBB', 'DSBB', 'WEBCASH', 'WECHAT', 'ALIPAY', 'BOOST', 'TNG', 'GRABPAY', 'MAE', 'SHOPEEPAY', 'FPX', 'FPX_B2B', 'DNQR', 'GPAY'])],
            'payment_slip' => ['nullable', 'file', 'max:2048'], // 2MB max to match PHP upload_max_filesize
            
            // Recurring Donation Information
            'recurring_frequency' => ['required_if:donation_type,recurring', 'string', Rule::in(['monthly', 'quarterly', 'yearly'])],
            'recurring_start_date' => ['nullable', 'date', 'after_or_equal:today'],
            'recurring_end_date' => ['nullable', 'date', 'after:recurring_start_date'],
            'recurring_perpetual' => ['nullable'],
            
            // Campaign Information
            'campaign_id' => ['nullable', 'integer', 'exists:campaigns,id'],
            'campaign_slug' => ['nullable', 'string', 'exists:campaigns,slug'],
            
            // Optional Information
            'message' => ['nullable', 'string', 'max:1000'],

            // Recaptcha v3
            'recaptcha_token' => ['required', 'string', new RecaptchaV3('donation')],
            'recaptcha_action' => ['nullable', 'string'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // Personal Information Messages
            'first_name.required' => 'First name is required.',
            'first_name.min' => 'First name must be at least 2 characters.',
            'first_name.max' => 'First name cannot exceed 255 characters.',
            'first_name.regex' => 'First name contains invalid characters.',
            
            'last_name.max' => 'Last name cannot exceed 255 characters.',
            'last_name.regex' => 'Last name contains invalid characters.',
            
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email address cannot exceed 255 characters.',
            'email.regex' => 'Please enter a valid email format.',
            
            'phone.max' => 'Phone number cannot exceed 20 characters.',
            'phone.regex' => 'Please enter a valid phone number.',
            
            // Donation Information Messages
            'amount.required' => 'Donation amount is required.',
            'amount.numeric' => 'Amount must be a valid number.',
            'amount.min' => 'Minimum donation amount is RM0.01.',
            'amount.max' => 'Maximum donation amount is RM999,999.99.',
            'amount.regex' => 'Amount must be a valid number with up to 2 decimal places.',
            
            'donation_type.required' => 'Please select a donation type.',
            'donation_type.in' => 'Please select a valid donation type.',
            
            'payment_method.required' => 'Please select a payment method.',
            'payment_method.in' => 'Please select a valid payment method.',
            
            'payment_code.in' => 'Invalid payment method selected.',
            
            // Payment Slip Messages
            'payment_slip.file' => 'Please upload a valid file.',
            'payment_slip.extensions' => 'Payment slip must be an image file (JPEG, PNG, GIF), PDF, or document file (DOC, DOCX, TXT, RTF).',
            'payment_slip.max' => 'Payment slip file size must be less than 2MB.',
            
            // Optional Information Messages
            'message.max' => 'Message cannot exceed 1000 characters.',
        ];
    }

    /**
     * Get custom attribute names for validation errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'last_name' => 'last name',
            'donation_type' => 'donation type',
            'payment_method' => 'payment method',
            'payment_slip' => 'payment slip',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Check honeypot field - if filled with meaningful content, it's likely a bot
        $websiteValue = trim($this->website ?? '');
        if (!empty($websiteValue) && strlen($websiteValue) > 3) {
            Log::warning('Honeypot field filled - possible bot submission', [
                'website_value' => $websiteValue,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
            abort(422, 'Invalid form submission detected.');
        }
        
        // Trim whitespace from string inputs and sanitize
        $this->merge([
            'first_name' => trim(strip_tags($this->first_name)),
            'last_name' => trim(strip_tags($this->last_name)),
            'email' => trim(strtolower($this->email)),
            'phone' => trim($this->phone),
            'message' => trim(strip_tags($this->message)),
            'amount' => $this->amount ? round(floatval($this->amount), 2) : null,
        ]);
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Additional amount validation
            if ($this->amount && ($this->amount < 0.01 || $this->amount > 999999.99)) {
                $validator->errors()->add('amount', 'Donation amount must be between RM0.01 and RM999,999.99.');
            }
            
            // Validate amount precision
            if ($this->amount && $this->amount != round($this->amount, 2)) {
                $validator->errors()->add('amount', 'Donation amount cannot have more than 2 decimal places.');
            }
            
            // Validate recurring donations can only use online payment
            if ($this->donation_type === 'recurring' && $this->payment_method !== 'credit') {
                $validator->errors()->add('payment_method', 'Recurring donations can only be processed through online payment (KiplePay).');
            }
            
            // Validate payment_code is required when payment_method is credit
            if ($this->payment_method === 'credit' && empty($this->payment_code)) {
                $validator->errors()->add('payment_code', 'Please select a specific payment method for online payment.');
            }
            
            // Validate payment slip for offline payments
            if ($this->payment_method === 'offline') {
                if ($this->hasFile('payment_slip')) {
                    $file = $this->file('payment_slip');
                    $allowedExtensions = ['jpeg', 'jpg', 'png', 'gif', 'pdf', 'doc', 'docx', 'txt', 'rtf'];
                    $extension = strtolower($file->getClientOriginalExtension());
                    
                    if (!in_array($extension, $allowedExtensions)) {
                        $validator->errors()->add('payment slip', 'Payment slip must be an image file (JPEG, PNG, GIF), PDF, or document file (DOC, DOCX, TXT, RTF).');
                    }
                    
                    // Additional MIME type validation for security
                    $allowedMimeTypes = [
                        'image/jpeg', 'image/png', 'image/gif',
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'text/plain',
                        'application/rtf'
                    ];
                    
                    if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
                        $validator->errors()->add('payment_slip', 'Invalid file type detected. Please upload a valid image, PDF, or document file.');
                    }
                } else {
                    $validator->errors()->add('payment_slip', 'Payment slip is required for offline donations.');
                }
            }
        });
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function failedValidation(Validator $validator)
    {
        // Log validation failure
        Log::warning('Donation form validation failed', [
            'errors' => $validator->errors()->toArray(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'is_ajax' => request()->ajax(),
        ]);

        // If this is an AJAX request, return JSON response
        if (request()->ajax()) {
            $errors = $validator->errors();
            $firstError = $errors->first();
            
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Please correct the following errors:',
                    'errors' => $errors->toArray(),
                    'first_error' => $firstError
                ], 422)
            );
        }

        // For non-AJAX requests, use default behavior
        parent::failedValidation($validator);
    }
}