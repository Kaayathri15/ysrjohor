<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'agency_name' => ['required', 'string'],
            'ssm_number' => ['required', 'unique:partners,ssm_number'],
            'organization_type' => ['required'],
            'years_in_operation' => ['required', 'integer', 'min:0'],
            'office_address' => ['required'],
            'website_url' => ['nullable', 'url'],

            'contact_person' => ['required'],
            'contact_phone' => ['required', 'regex:/^[0-9]+$/'],
            'contact_email' => ['required', 'email'],

            'core_services' => ['required', 'array'],
            'target_experience' => ['required'],
            'staff_count' => ['required'],
            'partnership_category' => ['required'],
            'proposed_contribution' => ['required'],
            'geographic_coverage' => ['required', 'array'],

            'csr_track_record' => ['required'],
            'conflict_of_interest' => ['required'],

            'profile_document_path' => ['required', 'mimes:pdf', 'max:5120'],
            'ssm_document_path' => ['required', 'mimes:pdf', 'max:5120'],
            'audit_document_path' => ['nullable', 'mimes:pdf', 'max:5120'],

            'authorized_signatory' => ['accepted'],
            'pdpa_consent' => ['accepted'],
        ];
    }
}