<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TestEmailDelivery extends Command
{
    protected $signature = 'test:email-delivery {email}';
    protected $description = 'Test email delivery to a specific email address';

    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Testing email delivery to: {$email}");
        
        $apiKey = 're_cGWz69EG_2UiBPJUf31QfH8wNvYSty1oX';
        $url = 'https://api.resend.com/emails';
        
        $data = [
            'from' => 'onboarding@resend.dev',
            'to' => [$email],
            'subject' => 'Test Email Delivery - ' . now()->format('Y-m-d H:i:s'),
            'html' => '<h2>Test Email</h2><p>This is a test email sent at ' . now()->format('Y-m-d H:i:s') . '</p><p>If you receive this, email delivery is working for your address!</p>'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            $this->error("cURL Error: {$error}");
            return 1;
        }
        
        $responseData = json_decode($response, true);
        
        if ($httpCode === 200) {
            $this->info("✅ Email sent successfully!");
            $this->info("Email ID: " . ($responseData['id'] ?? 'Unknown'));
            $this->info("Check your inbox at: {$email}");
            
            Log::info('Test email sent successfully', [
                'email' => $email,
                'response' => $responseData
            ]);
        } else {
            $this->error("❌ Failed to send email");
            $this->error("HTTP Code: {$httpCode}");
            $this->error("Response: {$response}");
            
            Log::error('Test email failed', [
                'email' => $email,
                'http_code' => $httpCode,
                'response' => $response
            ]);
        }
        
        return 0;
    }
}
