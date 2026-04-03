<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:1.00|max:999999.99',
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'donation_id' => 'nullable|exists:donations,id',
            'campaign_id' => 'nullable|integer|exists:campaigns,id',
            'campaign_slug' => 'nullable|string|exists:campaigns,slug',
            'payment_code' => 'nullable|string|in:CC,AFBB,AGRB,ALBB,AMBB,BIBB,BKRB,BMMB,BSNB,CIMB,HLBB,HSBC,KFHB,MYBB,MYBB2E,OCBC,PUBB,RHBB,SCBB,UOBB,DSBB,WEBCASH,WECHAT,ALIPAY,BOOST,TNG,GRABPAY,MAE,SHOPEEPAY,FPX,FPX_B2B,DNQR,GPAY',
            'country' => 'nullable|string|max:100',
            'delivery_charges' => 'nullable|numeric|min:0|max:9999.99',
            'service_charges' => 'nullable|numeric|min:0|max:9999.99',
            'custom_field_1' => 'nullable|string|max:255',
            'custom_field_2' => 'nullable|string|max:255',
            'custom_field_3' => 'nullable|string|max:255',
            'custom_field_4' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'amount.required' => 'Payment amount is required.',
            'amount.min' => 'Payment amount must be at least RM 1.00.',
            'amount.max' => 'Payment amount cannot exceed RM 999,999.99.',
            'customer_name.required' => 'Customer name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'phone.max' => 'Phone number cannot exceed 20 characters.',
            'donation_id.exists' => 'Selected donation does not exist.',
            'payment_code.in' => 'Invalid payment method selected.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'customer_name' => 'customer name',
            'donation_id' => 'donation',
            'payment_code' => 'payment method',
            'delivery_charges' => 'delivery charges',
            'service_charges' => 'service charges',
        ];
    }
}
