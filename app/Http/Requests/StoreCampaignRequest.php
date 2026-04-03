<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCampaignRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware/policy
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'required|string|max:500',
            'goal_amount' => 'required|numeric|min:1',
            'featured_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_featured' => 'boolean',
            'is_urgent' => 'boolean',
            'summary' => 'nullable|string',
            'challenge' => 'nullable|string',
            'challenge_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'challenge_bullets' => 'nullable|array',
            'challenge_bullets.*' => 'nullable|string|max:255',
            'challenge_extra_text' => 'nullable|string',
            'target_beneficiaries' => 'nullable|array',
            'campaign_type' => 'required|string|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The campaign name is required.',
            'description.required' => 'The campaign description is required.',
            'short_description.required' => 'The short description is required.',
            'goal_amount.required' => 'The goal amount is required.',
            'goal_amount.min' => 'The goal amount must be at least 1.',
            'featured_image.required' => 'Please upload a featured image.',
            'featured_image.image' => 'The featured image must be an image file.',
            'featured_image.max' => 'The featured image must not exceed 2MB.',
            'start_date.required' => 'The start date is required.',
            'end_date.required' => 'The end date is required.',
            'end_date.after' => 'The end date must be after the start date.',
            'campaign_type.required' => 'Please select a campaign type.',
        ];
    }
}



