<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('configurations')) {
                // Override KiplePay Configuration
                \Illuminate\Support\Facades\Config::set('kiplepay.merchant_id', \App\Models\Configuration::get('kiplepay_merchant_id', config('kiplepay.merchant_id')));
                \Illuminate\Support\Facades\Config::set('kiplepay.merchant_secret', \App\Models\Configuration::get('kiplepay_merchant_secret', config('kiplepay.merchant_secret')));
                \Illuminate\Support\Facades\Config::set('kiplepay.hash_type', \App\Models\Configuration::get('kiplepay_hash_type', config('kiplepay.hash_type')));
                \Illuminate\Support\Facades\Config::set('kiplepay.environment', \App\Models\Configuration::get('kiplepay_environment', config('kiplepay.environment')));
                \Illuminate\Support\Facades\Config::set('kiplepay.recurring_api_key', \App\Models\Configuration::get('kiplepay_recurring_api_key', config('kiplepay.recurring_api_key')));
                \Illuminate\Support\Facades\Config::set('kiplepay.return_url', \App\Models\Configuration::get('kiplepay_return_url', config('kiplepay.return_url')));
                \Illuminate\Support\Facades\Config::set('kiplepay.callback_url', \App\Models\Configuration::get('kiplepay_callback_url', config('kiplepay.callback_url')));
        
                // UAT URLs
                \Illuminate\Support\Facades\Config::set('kiplepay.urls.uat.gateway', \App\Models\Configuration::get('kiplepay_uat_gateway_url', config('kiplepay.urls.uat.gateway')));
                \Illuminate\Support\Facades\Config::set('kiplepay.urls.uat.enquiry', \App\Models\Configuration::get('kiplepay_uat_enquiry_url', config('kiplepay.urls.uat.enquiry')));
                \Illuminate\Support\Facades\Config::set('kiplepay.urls.uat.api_base', \App\Models\Configuration::get('kiplepay_uat_api_base_url', config('kiplepay.urls.uat.api_base')));
                \Illuminate\Support\Facades\Config::set('kiplepay.urls.uat.recurring_api', \App\Models\Configuration::get('kiplepay_uat_recurring_api_url', config('kiplepay.urls.uat.recurring_api')));
        
                // Production URLs
                \Illuminate\Support\Facades\Config::set('kiplepay.urls.production.gateway', \App\Models\Configuration::get('kiplepay_production_gateway_url', config('kiplepay.urls.production.gateway')));
                \Illuminate\Support\Facades\Config::set('kiplepay.urls.production.enquiry', \App\Models\Configuration::get('kiplepay_production_enquiry_url', config('kiplepay.urls.production.enquiry')));
                \Illuminate\Support\Facades\Config::set('kiplepay.urls.production.api_base', \App\Models\Configuration::get('kiplepay_production_api_base_url', config('kiplepay.urls.production.api_base')));
                \Illuminate\Support\Facades\Config::set('kiplepay.urls.production.recurring_api', \App\Models\Configuration::get('kiplepay_production_recurring_api_url', config('kiplepay.urls.production.recurring_api')));
        
                // Test Accounts
                \Illuminate\Support\Facades\Config::set('kiplepay.test_accounts.merchant_id', \App\Models\Configuration::get('kiplepay_test_merchant_id', config('kiplepay.test_accounts.merchant_id')));
                \Illuminate\Support\Facades\Config::set('kiplepay.test_accounts.merchant_secret', \App\Models\Configuration::get('kiplepay_test_merchant_secret', config('kiplepay.test_accounts.merchant_secret')));
                \Illuminate\Support\Facades\Config::set('kiplepay.test_accounts.member_id', \App\Models\Configuration::get('kiplepay_test_member_id', config('kiplepay.test_accounts.member_id')));
                \Illuminate\Support\Facades\Config::set('kiplepay.test_accounts.member_password', \App\Models\Configuration::get('kiplepay_test_member_password', config('kiplepay.test_accounts.member_password')));
            }
        } catch (\Exception $e) {
            // Log error or ignore if DB is not ready
        }
    }
}
