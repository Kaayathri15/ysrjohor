<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class TestMailgun extends Command
{
    protected $signature = 'test:mailgun {email}';
    protected $description = 'Test email delivery using Mailgun API';

    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Testing Mailgun delivery to: {$email}");
        
        // Mailgun API credentials (you'll need to sign up at mailgun.com)
        $apiKey = 'your_mailgun_api_key'; // Replace with your Mailgun API key
        $domain = 'your_domain.mailgun.org'; // Replace with your Mailgun domain
        
        $url = "https://api.mailgun.net/v3/{$domain}/messages";
        
        $data = [
            'from' => "Your Foundation <noreply@{$domain}>",
            'to' => $email,
            'subject' => 'Test Email from Mailgun - ' . now()->format('Y-m-d H:i:s'),
            'html' => '<h2>Test Email from Mailgun</h2><p>This is a test email sent at ' . now()->format('Y-m-d H:i:s') . '</p><p>If you receive this, Mailgun delivery is working!</p>'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Basic ' . base64_encode("api:{$apiKey}")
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
            $this->info("✅ Mailgun email sent successfully!");
            $this->info("Message ID: " . ($responseData['id'] ?? 'Unknown'));
            $this->info("Check your inbox at: {$email}");
            
            Log::info('Mailgun test email sent successfully', [
                'email' => $email,
                'response' => $responseData
            ]);
        } else {
            $this->error("❌ Failed to send email via Mailgun");
            $this->error("HTTP Code: {$httpCode}");
            $this->error("Response: {$response}");
            
            Log::error('Mailgun test email failed', [
                'email' => $email,
                'http_code' => $httpCode,
                'response' => $response
            ]);
        }
        
        return 0;
    }
}
