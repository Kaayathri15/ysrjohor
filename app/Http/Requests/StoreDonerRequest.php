<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use App\Rules\RecaptchaV3;

class StoreDonerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Allow all users to create donor profiles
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
            // 'website' => ['nullable', 'string', 'max:0'],
            
            // Personal Information
            'first_name' => ['required', 'string', 'max:255', 'min:2', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
            'last_name' => ['required', 'string', 'max:255', 'min:2', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
            'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                'unique:donors,email',
                'unique:users,email',
            ],
            'phone' => ['required', 'string', 'max:20', 'min:10', 'regex:/^[\+]?[0-9\s\-\(\)]+$/'],
            'date_of_birth' => ['required', 'date', 'before:today', 'after:1900-01-01', 'before:-13 years'], // Must be at least 13 years old
            'gender' => ['required', 'string', Rule::in(['male', 'female', 'other', 'prefer_not_to_say'])],
            
            // Address Information
            'address' => ['required', 'string', 'max:500', 'regex:/^[a-zA-Z0-9\s\-\'\.\,\#\/]+$/'],
            'city' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
            'state' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
            'country' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
            'postal_code' => ['required', 'string', 'max:20', 'regex:/^[a-zA-Z0-9\s\-]+$/'],
            
            // Professional Information (Optional)
            'occupation' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\-\'\.\,\&]+$/'],
            'company' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\s\-\'\.\,\&]+$/'],
            
            // Additional Information (Optional)
            'notes' => ['nullable', 'string', 'max:1000'],

            // Account credentials for registration
            'password' => ['required', 'string', 'min:8', 'max:255', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
            'password_confirmation' => ['required', 'same:password'],

            // Recaptcha v3
            'recaptcha_token' => ['required', 'string', new RecaptchaV3('donor_profile')],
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
            // Honeypot field handled in prepareForValidation
            
            // Personal Information Messages
            'first_name.required' => 'First name is required.',
            'first_name.min' => 'First name must be at least 2 characters.',
            'first_name.max' => 'First name cannot exceed 255 characters.',
            'first_name.regex' => 'First name contains invalid characters.',
            
            'last_name.required' => 'Last name is required.',
            'last_name.min' => 'Last name must be at least 2 characters.',
            'last_name.max' => 'Last name cannot exceed 255 characters.',
            'last_name.regex' => 'Last name contains invalid characters.',
            
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'email.max' => 'Email address cannot exceed 255 characters.',
            
            'phone.required' => 'Phone number is required.',
            'phone.min' => 'Phone number must be at least 10 characters.',
            'phone.max' => 'Phone number cannot exceed 20 characters.',
            'phone.regex' => 'Please enter a valid phone number.',
            
            'date_of_birth.required' => 'Date of birth is required.',
            'date_of_birth.date' => 'Please enter a valid date.',
            'date_of_birth.before' => 'You must be at least 13 years old to create a profile.',
            'date_of_birth.after' => 'Please enter a valid date of birth.',
            
            'gender.required' => 'Please select your gender.',
            'gender.in' => 'Please select a valid gender option.',
            
            // Address Information Messages
            'address.required' => 'Street address is required.',
            'address.max' => 'Address cannot exceed 500 characters.',
            'address.regex' => 'Address contains invalid characters.',
            
            'city.required' => 'City is required.',
            'city.max' => 'City name cannot exceed 255 characters.',
            'city.regex' => 'City name contains invalid characters.',
            
            'state.required' => 'State/Province is required.',
            'state.max' => 'State/Province cannot exceed 255 characters.',
            'state.regex' => 'State/Province contains invalid characters.',
            
            'country.required' => 'Country is required.',
            'country.max' => 'Country name cannot exceed 255 characters.',
            'country.regex' => 'Country name contains invalid characters.',
            
            'postal_code.required' => 'Postal code is required.',
            'postal_code.max' => 'Postal code cannot exceed 20 characters.',
            'postal_code.regex' => 'Postal code contains invalid characters.',
            
            // Professional Information Messages
            'occupation.max' => 'Occupation cannot exceed 255 characters.',
            'occupation.regex' => 'Occupation contains invalid characters.',
            'company.max' => 'Company name cannot exceed 255 characters.',
            'company.regex' => 'Company name contains invalid characters.',
            
            // Additional Information Messages
            'notes.max' => 'Notes cannot exceed 1000 characters.',

            // Account credential messages
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must contain at least one letter and one number.',
            'password_confirmation.required' => 'Please confirm your password.',
            'password_confirmation.same' => 'Passwords do not match.',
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
            'date_of_birth' => 'date of birth',
            'postal_code' => 'postal code',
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
            'address' => trim(strip_tags($this->address)),
            'city' => trim(strip_tags($this->city)),
            'state' => trim(strip_tags($this->state)),
            'country' => trim(strip_tags($this->country)),
            'postal_code' => trim($this->postal_code),
            'occupation' => trim(strip_tags($this->occupation)),
            'company' => trim(strip_tags($this->company)),
            'notes' => trim(strip_tags($this->notes)),
        ]);
    }

    // No after validator hook needed; handled by RecaptchaV3 rule
}
