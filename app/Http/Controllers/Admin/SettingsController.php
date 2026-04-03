<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingsRequest;
use App\Models\Configuration;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Display the settings page
     */
    public function index(): View
    {
        $settings = [
            'currency_symbol' => Configuration::get('currency_symbol', 'RM'),
            'site_name' => Configuration::get('site_name', 'Foundation Platform'),
            'site_description' => Configuration::get('site_description', 'A platform for charitable giving'),
            'contact_email' => Configuration::get('contact_email', ''),
            'contact_phone' => Configuration::get('contact_phone', ''),
            'kiplepay_merchant_id' => Configuration::get('kiplepay_merchant_id', config('kiplepay.merchant_id')),
            'kiplepay_merchant_secret' => Configuration::get('kiplepay_merchant_secret', config('kiplepay.merchant_secret')),
            'kiplepay_environment' => Configuration::get('kiplepay_environment', config('kiplepay.environment')),
            'kiplepay_recurring_api_key' => Configuration::get('kiplepay_recurring_api_key', config('kiplepay.recurring_api_key')),
            'kiplepay_hash_type' => Configuration::get('kiplepay_hash_type', config('kiplepay.hash_type', '1')),
            'kiplepay_return_url' => Configuration::get('kiplepay_return_url', config('kiplepay.return_url', '/payment/return')),
            'kiplepay_callback_url' => Configuration::get('kiplepay_callback_url', config('kiplepay.callback_url', '/payment/callback')),
            
            // UAT URLs
            'kiplepay_uat_gateway_url' => Configuration::get('kiplepay_uat_gateway_url', config('kiplepay.urls.uat.gateway')),
            'kiplepay_uat_enquiry_url' => Configuration::get('kiplepay_uat_enquiry_url', config('kiplepay.urls.uat.enquiry')),
            'kiplepay_uat_api_base_url' => Configuration::get('kiplepay_uat_api_base_url', config('kiplepay.urls.uat.api_base')),
            'kiplepay_uat_recurring_api_url' => Configuration::get('kiplepay_uat_recurring_api_url', config('kiplepay.urls.uat.recurring_api')),
            
            // Production URLs
            'kiplepay_production_gateway_url' => Configuration::get('kiplepay_production_gateway_url', config('kiplepay.urls.production.gateway')),
            'kiplepay_production_enquiry_url' => Configuration::get('kiplepay_production_enquiry_url', config('kiplepay.urls.production.enquiry')),
            'kiplepay_production_api_base_url' => Configuration::get('kiplepay_production_api_base_url', config('kiplepay.urls.production.api_base')),
            'kiplepay_production_recurring_api_url' => Configuration::get('kiplepay_production_recurring_api_url', config('kiplepay.urls.production.recurring_api')),
            
            // Test Account
            'kiplepay_test_merchant_id' => Configuration::get('kiplepay_test_merchant_id', config('kiplepay.test_accounts.merchant_id')),
            'kiplepay_test_merchant_secret' => Configuration::get('kiplepay_test_merchant_secret', config('kiplepay.test_accounts.merchant_secret')),
            'kiplepay_test_member_id' => Configuration::get('kiplepay_test_member_id', config('kiplepay.test_accounts.member_id')),
            'kiplepay_test_member_password' => Configuration::get('kiplepay_test_member_password', config('kiplepay.test_accounts.member_password')),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        // Update currency symbol
        Configuration::set(
            'currency_symbol',
            $request->currency_symbol,
            'string',
            'Global currency symbol used throughout the application'
        );

        // Update site name
        Configuration::set(
            'site_name',
            $request->site_name,
            'string',
            'The name of the website'
        );

        // Update site description
        Configuration::set(
            'site_description',
            $request->site_description,
            'string',
            'Brief description of the website'
        );

        // Update contact email
        Configuration::set(
            'contact_email',
            $request->contact_email,
            'string',
            'Primary contact email address'
        );

        // Update contact phone
        Configuration::set(
            'contact_phone',
            $request->contact_phone,
            'string',
            'Primary contact phone number'
        );

        // Update KiplePay Merchant ID
        if ($request->has('kiplepay_merchant_id')) {
            Configuration::set(
                'kiplepay_merchant_id',
                $request->kiplepay_merchant_id,
                'string',
                'KiplePay Merchant ID'
            );
        }

        // Update KiplePay Merchant Secret
        if ($request->has('kiplepay_merchant_secret')) {
            // Only update if not empty (to allow keeping existing one if masked)
            // But here we are just saving everything. 
            Configuration::set(
                'kiplepay_merchant_secret',
                $request->kiplepay_merchant_secret,
                'string', // sensitive
                'KiplePay Merchant Secret Key'
            );
        }

        // Update KiplePay Environment
        if ($request->has('kiplepay_environment')) {
            Configuration::set(
                'kiplepay_environment',
                $request->kiplepay_environment,
                'string',
                'KiplePay Environment (uat/production)'
            );
        }

        // Update KiplePay Recurring API Key
        if ($request->has('kiplepay_recurring_api_key')) {
            Configuration::set(
                'kiplepay_recurring_api_key',
                $request->kiplepay_recurring_api_key,
                'string',
                'KiplePay Recurring Payment API Key'
            );
        }

        // Update KiplePay Hash Type
        if ($request->has('kiplepay_hash_type')) {
            Configuration::set('kiplepay_hash_type', $request->kiplepay_hash_type, 'string', 'KiplePay Hash Type');
        }

        // Update KiplePay Return & Callback URLs
        if ($request->has('kiplepay_return_url')) {
            Configuration::set('kiplepay_return_url', $request->kiplepay_return_url, 'string', 'KiplePay Return URL');
        }
        if ($request->has('kiplepay_callback_url')) {
            Configuration::set('kiplepay_callback_url', $request->kiplepay_callback_url, 'string', 'KiplePay Callback URL');
        }

        // Update UAT URLs
        if ($request->has('kiplepay_uat_gateway_url')) {
            Configuration::set('kiplepay_uat_gateway_url', $request->kiplepay_uat_gateway_url, 'string', 'UAT Gateway URL');
        }
        if ($request->has('kiplepay_uat_enquiry_url')) {
            Configuration::set('kiplepay_uat_enquiry_url', $request->kiplepay_uat_enquiry_url, 'string', 'UAT Enquiry URL');
        }
        if ($request->has('kiplepay_uat_api_base_url')) {
            Configuration::set('kiplepay_uat_api_base_url', $request->kiplepay_uat_api_base_url, 'string', 'UAT API Base URL');
        }
        if ($request->has('kiplepay_uat_recurring_api_url')) {
            Configuration::set('kiplepay_uat_recurring_api_url', $request->kiplepay_uat_recurring_api_url, 'string', 'UAT Recurring API URL');
        }

        // Update Production URLs
        if ($request->has('kiplepay_production_gateway_url')) {
            Configuration::set('kiplepay_production_gateway_url', $request->kiplepay_production_gateway_url, 'string', 'Production Gateway URL');
        }
        if ($request->has('kiplepay_production_enquiry_url')) {
            Configuration::set('kiplepay_production_enquiry_url', $request->kiplepay_production_enquiry_url, 'string', 'Production Enquiry URL');
        }
        if ($request->has('kiplepay_production_api_base_url')) {
            Configuration::set('kiplepay_production_api_base_url', $request->kiplepay_production_api_base_url, 'string', 'Production API Base URL');
        }
        if ($request->has('kiplepay_production_recurring_api_url')) {
            Configuration::set('kiplepay_production_recurring_api_url', $request->kiplepay_production_recurring_api_url, 'string', 'Production Recurring API URL');
        }

        // Update Test Account Credentials
        if ($request->has('kiplepay_test_merchant_id')) {
            Configuration::set('kiplepay_test_merchant_id', $request->kiplepay_test_merchant_id, 'string', 'Test Merchant ID');
        }
        if ($request->has('kiplepay_test_merchant_secret')) {
            Configuration::set('kiplepay_test_merchant_secret', $request->kiplepay_test_merchant_secret, 'string', 'Test Merchant Secret');
        }
        if ($request->has('kiplepay_test_member_id')) {
            Configuration::set('kiplepay_test_member_id', $request->kiplepay_test_member_id, 'string', 'Test Member ID');
        }
        if ($request->has('kiplepay_test_member_password')) {
            Configuration::set('kiplepay_test_member_password', $request->kiplepay_test_member_password, 'string', 'Test Member Password');
        }

        // Clear all configuration cache
        Configuration::clearCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully.');
    }

    /**
     * Reset settings to default
     */
    public function reset(): RedirectResponse
    {
        // Reset to default values
        Configuration::set('currency_symbol', 'RM', 'string', 'Global currency symbol used throughout the application');
        Configuration::set('site_name', 'Foundation Platform', 'string', 'The name of the website');
        Configuration::set('site_description', 'A platform for charitable giving', 'string', 'Brief description of the website');
        Configuration::set('contact_email', '', 'string', 'Primary contact email address');
        Configuration::set('contact_phone', '', 'string', 'Primary contact phone number');

        // Clear all configuration cache
        Configuration::clearCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings reset to default values.');
    }
}