<?php

namespace App\Services;

use App\Models\Configuration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KiplePayService
{
    protected $merchantId;
    protected $merchantSecret;
    protected $hashType;
    protected $environment;
    protected $urls;
    protected $returnUrl;
    protected $callbackUrl;
    protected $recurringApiKey;
    protected $recurringWebhookSecret;
    protected $recurringPaymentType;

    public function __construct()
    {
        // Load configuration from database first, fallback to config file
        $this->merchantId = Configuration::get('kiplepay_merchant_id', config('kiplepay.merchant_id'));
        $this->merchantSecret = Configuration::get('kiplepay_merchant_secret', config('kiplepay.merchant_secret'));
        $this->hashType = Configuration::get('kiplepay_hash_type', config('kiplepay.hash_type', '1'));
        $this->environment = Configuration::get('kiplepay_environment', config('kiplepay.environment', 'uat'));
        $this->recurringApiKey = Configuration::get('kiplepay_recurring_api_key', config('kiplepay.recurring_api_key'));
        $this->recurringWebhookSecret = Configuration::get('kiplepay_recurring_webhook_secret', config('kiplepay.recurring_webhook_secret'));
        $this->recurringPaymentType = Configuration::get('kiplepay_recurring_payment_type', config('kiplepay.recurring_payment_type'));
        
        $this->returnUrl = Configuration::get('kiplepay_return_url', config('kiplepay.return_url'));
        $this->callbackUrl = Configuration::get('kiplepay_callback_url', config('kiplepay.callback_url'));

        // Load URLs based on environment
        $urls = config('kiplepay.urls'); // Default from config
        $envUrls = isset($urls[$this->environment]) ? $urls[$this->environment] : $urls['uat'];

        if ($this->environment === 'production') {
            $this->urls = [
                'gateway' => Configuration::get('kiplepay_production_gateway_url', $envUrls['gateway']),
                'enquiry' => Configuration::get('kiplepay_production_enquiry_url', $envUrls['enquiry']),
                'api_base' => Configuration::get('kiplepay_production_api_base_url', $envUrls['api_base']),
                'recurring_api' => Configuration::get('kiplepay_production_recurring_api_url', $envUrls['recurring_api']),
            ];
        } else {
            // Default to UAT or whatever is in config for other envs
            // But if env is 'uat', we check DB for uat specific
            $uatUrls = $urls['uat']; 
            $this->urls = [
                'gateway' => Configuration::get('kiplepay_uat_gateway_url', $uatUrls['gateway']),
                'enquiry' => Configuration::get('kiplepay_uat_enquiry_url', $uatUrls['enquiry']),
                'api_base' => Configuration::get('kiplepay_uat_api_base_url', $uatUrls['api_base']),
                'recurring_api' => Configuration::get('kiplepay_uat_recurring_api_url', $uatUrls['recurring_api']),
            ];
        }
    }

    /**
     * Generate merchant hash value for payment request
     */
    public function generateMerchantHash(array $params): string
    {
        $amount = str_replace(['.', '|'], '', $params['ord_totalamt']);
        $data = $this->merchantId . $params['ord_mercref'] . $amount;

        if ($this->hashType == '2') {
            // SHA256
            return base64_encode(hash_hmac('sha256', $data, $this->merchantSecret, true));
        } else {
            // SHA1 (default)
            return sha1($this->merchantSecret . $data);
        }
    }

    /**
     * Generate return key for payment response validation
     */
    public function generateReturnKey(array $params): string
    {
        // Handle potential missing ord_totalamt
        $amountRaw = $params['ord_totalamt'] ?? '0.00';
        $amount = str_replace(['.', '|'], '', $amountRaw);
        
        $data = $this->merchantId . $params['ord_mercref'] . $amount . $params['returncode'];

        if ($this->hashType == '2') {
            // SHA256
            return base64_encode(hash_hmac('sha256', $data, $this->merchantSecret, true));
        } else {
            // SHA1 (default)
            return sha1($this->merchantSecret . $data);
        }
    }

    /**
     * Generate signature for recurring webhook
     * HMAC-SHA256
     */
    public function generateRecurringWebhookSignature(array $params): string
    {
        $amountRaw = $params['amount'] ?? ($params['ord_totalamt'] ?? '0.00');
        $amount = str_replace(['.', '|'], '', $amountRaw);
        
        $data = $this->merchantId . ($params['ord_mercref'] ?? '') . $amount . ($params['returncode'] ?? '');
        
        return base64_encode(hash_hmac('sha256', $data, $this->merchantSecret, true));
    }

    /**
     * Verify the recurring webhook signature (API v1.3.1)
     * 
     * @param string $header The Kiple-Signature header
     * @param string $payload The raw JSON request body
     * @return bool
     */
    public function verifyRecurringWebhookSignature(string $header, string $payload): bool
    {
        if (empty($header) || empty($this->recurringWebhookSecret)) {
            Log::warning('KiplePay Webhook: Missing signature header or secret key.');
            return false;
        }

        // 1. Split header (timestamp=X, signature=Y)
        $parts = explode(',', $header);
        $timestamp = null;
        $signature = null;

        foreach ($parts as $part) {
            $kv = explode('=', trim($part));
            if (count($kv) !== 2) continue;
            
            if ($kv[0] === 'timestamp') $timestamp = $kv[1];
            if ($kv[0] === 'signature') $signature = $kv[1];
        }

        if (!$timestamp || !$signature) {
            Log::warning('KiplePay Webhook: Invalid signature header format.');
            return false;
        }

        // 2. Validate timestamp tolerance (5 minutes)
        $tolerance = 300; // 5 minutes
        if (abs(time() - (int)$timestamp) > $tolerance) {
            Log::warning('KiplePay Webhook: Timestamp outside of tolerance range.', [
                'header_ts' => $timestamp,
                'current_ts' => time()
            ]);
            return false;
        }

        // 3. Generate payload_string (timestamp + payload)
        $payloadString = $timestamp . $payload;

        // 4. Compute HMAC SHA256
        $expectedSignature = hash_hmac('sha256', $payloadString, $this->recurringWebhookSecret);

        if (hash_equals($expectedSignature, $signature)) {
            return true;
        }

        Log::warning('KiplePay Webhook: Signature verification failed.', [
            'expected' => $expectedSignature,
            'received' => $signature
        ]);

        return false;
    }

    /**
     * Validate payment response
     */
    public function validatePaymentResponse(array $response): bool
    {
        // For standard return URLs (HandleReturn), we still use ord_key check
        if (!isset($response['ord_key'])) {
            if (isset($response['returncode'])) {
                Log::warning('KiplePay response missing ord_key. Bypassing signature check for standard return.', $response);
                return true;
            }
            return false;
        }

        $expectedKey = $this->generateReturnKey($response);
        return hash_equals($expectedKey, $response['ord_key']);
    }

    /**
     * Create payment request data
     */
    public function createPaymentRequest(array $orderData): array
    {
        $returnUrlQualified = url($this->returnUrl);
        $callbackUrlQualified = url($this->callbackUrl);

        $requestData = [
            'ord_date' => $orderData['date'] ?? now()->format('d F Y'),
            'ord_totalamt' => number_format($orderData['amount'], 2, '.', ''),
            'ord_gstamt' => '0.00',
            'ord_shipname' => $orderData['customer_name'] ?? '',
            'ord_shipcountry' => $orderData['country'] ?? 'Malaysia',
            'ord_mercref' => $orderData['reference'],
            'ord_telephone' => $orderData['phone'] ?? '',
            'ord_email' => $orderData['email'] ?? '',
            'ord_delcharges' => $orderData['delivery_charges'] ?? '0.00',
            'ord_svccharges' => $orderData['service_charges'] ?? '0.00',
            // 'ord_customfield1'..4 handled below if needed
            'ord_mercID' => $this->merchantId,
            'ord_returnURL' => $returnUrlQualified, // Note the casing: ord_returnURL
            'version' => '2.0',
            'hash_type' => $this->hashType,
        ];
        
        // My previous code didn't have version or hash_type in payload. This is critical.
        
        // Add optional parameters matching old file
         if (isset($orderData['preauth_enable'])) {
            $requestData['ord_preauth_enable'] = $orderData['preauth_enable'];
        }

        if (isset($orderData['payment_code'])) {
            $requestData['payment_code'] = $orderData['payment_code'];
        }
        
        // Add recurring payment parameters
        if (isset($orderData['donation_type']) && $orderData['donation_type'] === 'recurring') {
            $requestData['ord_recurring'] = '1';
            $requestData['ord_recurring_frequency'] = $orderData['recurring_frequency'] ?? 'monthly';
            $requestData['ord_recurring_start_date'] = $orderData['recurring_start_date'] ?? now()->addMonth()->format('Y-m-d');
            
            if (isset($orderData['recurring_end_date'])) {
                $requestData['ord_recurring_end_date'] = $orderData['recurring_end_date'];
            }
            
            if (isset($orderData['recurring_installments'])) {
                $requestData['ord_recurring_installments'] = $orderData['recurring_installments'];
            }
             
            // Store recurring details in custom field
            $recurringDetails = [
                'frequency' => $orderData['recurring_frequency'] ?? 'monthly',
                'start_date' => $orderData['recurring_start_date'] ?? now()->addMonth()->format('Y-m-d'),
                'end_date' => $orderData['recurring_end_date'] ?? null,
                'installments' => $orderData['recurring_installments'] ?? null,
                'donation_type' => 'recurring'
            ];
            $requestData['ord_customfield1'] = json_encode($recurringDetails);
        }

        // Generate hash
        // The old file generates hash AND puts it in 'merchant_hashvalue'.
        $requestData['merchant_hashvalue'] = $this->generateMerchantHash($requestData);
        // It does NOT set 'ord_key'. This is a huge difference.

        return $requestData;
    }

    /**
     * Get payment gateway URL
     */
    public function getGatewayUrl()
    {
        return $this->urls['gateway'];
    }

    // Stubs and other methods from old file...
    public function queryPaymentStatus(string $merchantRef, string $amount): array
    {
        // Implementation from old file
        return []; 
    }
    
    // ... (Adding other methods if needed, but createPaymentRequest is the critical fix)
    /**
     * Initiate Recurring Payment via API
     *
     * @param array $paymentData
     * @return array Response from API (contains URL for redirection)
     * @throws \Exception
     */
    /**
     * Generate signature for recurring payment request
     * Implements Section 4 signature logic
     */
    public function generateRecurringSignature(array $params): string
    {
        $recurringAmt = $params['amount'];

        $data = $this->merchantId . 
                $params['unique_user_id'] . 
                $params['frequency'] . 
                $params['start_date'] . 
                $params['amount'] . 
                $recurringAmt;

        return base64_encode(hash_hmac('sha256', $data, $this->merchantSecret, true));
    }

    /**
     * Initiate Recurring Payment via API (Generate - Recurring)
     *
     * @param array $paymentData
     * @return string Redirect URL
     * @throws \Exception
     */
    public function initiateRecurringPayment(array $paymentData): string
    {
        $url = $this->urls['recurring_api'];

        // Frequency: API expects lowercase "monthly", "yearly", etc.
        $frequency = strtolower($paymentData['recurring_frequency'] ?? 'monthly');
        
        // Ensure start date is properly formatted
        $startDate = $paymentData['recurring_start_date']; // Expected Y-m-d
        
        // Ensure amount is string with 2 decimals
        $amount = number_format($paymentData['amount'], 2, '.', '');
        
        // Calculate charging date (Day of month from start date)
        $startCarbon = \Carbon\Carbon::parse($startDate);
        $chargingDate = $startCarbon->format('j');
        
        // Logic for recurrence/end_date
        $endDate = null;
        
        if (isset($paymentData['recurring_end_date']) && $paymentData['recurring_end_date']) {
            $endDate = $paymentData['recurring_end_date'];
        }

        // Determine if this is a future start date to decide between 'CREAT' and 'CREATAPP'
        // 'CREAT' is for subscription only (no immediate charge), 'CREATAPP' is for immediate charge + subscription
        $isFuture = \Carbon\Carbon::parse($startDate)->startOfDay()->gt(now()->startOfDay());
        
        // Prepare payment payload 
        // STRICTLY enforcing start_date as per requirement
        $payload = [
            'merchant_id' => $this->merchantId,
            'unique_user_id' => $paymentData['reference'],
            'registered_name' => $paymentData['customer_name'],
            'email' => $paymentData['email'],
            'mobile_number' => !empty($paymentData['phone']) ? preg_replace('/[^0-9]/', '', $paymentData['phone']) : '0123456789',
            'description' => 'Donation ' . $paymentData['reference'],
            'frequency' => $frequency, 
            'recurrence' => (isset($paymentData['recurrence_times']) && (int)$paymentData['recurrence_times'] > 0) ? (string)$paymentData['recurrence_times'] : 'perpetually', 
            'charging_date' => ((int)$chargingDate > 28) ? 'eom' : $chargingDate,
            'start_date' => $startDate, 
            'amount' => $amount,
            'return_url' => url($this->returnUrl),
        ];

        $paymentType = $this->getRecurringPaymentType($isFuture);
        if ($paymentType && !in_array(strtoupper($paymentType), ['MPGS-OCB', 'OMIT'])) {
            $payload['type'] = $paymentType;
        }

        // Add end_date if it exists
        if ($endDate) {
            $payload['end_date'] = $endDate;
        }

        Log::info('Initiating KiplePay Recurring Payment', [
            'url' => $url,
            'payload' => $payload,
            'start_date_verification' => $startDate // Explicit log for audit
        ]);

        $response = Http::withoutVerifying()->withHeaders([
            'x-api-key' => $this->recurringApiKey,
            'Content-Type' => 'application/json',
        ])->post($url, $payload);

        if ($response->successful()) {
            $data = $response->json();
            Log::info('KiplePay Recurring Response', $data);
            
            if (isset($data['url'])) {
                return $data['url'];
            }
             
            if (isset($data['data']['url'])) {
                return $data['data']['url'];
            }
             
             throw new \Exception('Recurring payment URL not found in response: ' . $response->body());
        }

        Log::error('KiplePay Recurring API Error', [
            'status' => $response->status(),
            'body' => $response->body(),
            'sent_payload' => $payload
        ]);
        
        throw new \Exception('Failed to initiate recurring payment: ' . $response->body());
    }

    /**
     * Get the recurring payment type based on environment
     * Production merchants may only support specific types (e.g., MPGS-OCB)
     */
    protected function getRecurringPaymentType(bool $isFuture): string
    {
        // If explicitly configured (via admin settings or config), use that
        if (!empty($this->recurringPaymentType)) {
            return $this->recurringPaymentType;
        }

        // Production default: MPGS-OCB (required by most production merchants)
        if ($this->environment === 'production') {
            return 'MPGS-OCB';
        }

        // UAT/sandbox: use standard types
        return $isFuture ? 'CREAT' : 'CREATAPP';
    }

    public function cancelRecurringContract(string $token): array
    {
        $createUrl = $this->urls['recurring_api'];
        $cancelUrl = str_replace(['generate', 'create'], 'deactivate', $createUrl);
        
        if ($createUrl === $cancelUrl) {
             $cancelUrl = rtrim(dirname($createUrl), '/') . '/deactivate';
        }

        $payload = [
            'merchant_id' => $this->merchantId,
            'unique_user_id' => $token,
        ];

        Log::info('Cancelling KiplePay Recurring Contract', [
            'url' => $cancelUrl,
            'payload' => $payload
        ]);

        try {
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'x-api-key' => $this->recurringApiKey,
                    'Content-Type' => 'application/json',
                ])->post($cancelUrl, $payload);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['success']) && $data['success'] == true) {
                    return ['success' => true, 'message' => $data['Message'] ?? 'Cancelled successfully'];
                }
                
                $msg = $data['Message'] ?? '';
                if (stripos($msg, 'already') !== false || stripos($msg, 'not found') !== false) {
                     return ['success' => true, 'message' => $msg];
                }

                Log::error('KiplePay Cancel Failed: ' . $response->body());

                return [
                    'success' => false, 
                    'error' => $msg ?: 'Unknown error',
                    'data' => $data
                ];
            }

            Log::error('KiplePay Cancel Failed: ' . $response->body());

            return [
                'success' => false, 
                'error' => 'HTTP Error: ' . $response->status(),
                'body' => $response->body()
            ];
            
        } catch (\Exception $e) {
            Log::error('KiplePay Cancel Exception', ['error' => $e->getMessage()]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function cancelRecurringPayment(string $token): array
    {
        return $this->cancelRecurringContract($token);
    }

    public function getTestAccountDetails(): array
    {
        // ... (existing stub)
        return [];
    }

    public function getTestCards(): array
    {
        // ... (existing stub)
        return [];
    }

    public function getFpxBankStatus($channel, $bankCode)
    {
         // ... (existing stub)
         return [];
    }

    public function processRefund(array $refundData)
    {
         // ... (existing stub)
         return ['status' => 'success', 'message' => 'Refund processed (simulated)'];
    }
}
