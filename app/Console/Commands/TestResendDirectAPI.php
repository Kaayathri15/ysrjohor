<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestResendDirectAPI extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:resend-direct-api {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Resend email using direct API call';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info('Testing Resend email using direct API call...');
        
        try {
            // Use cURL to make direct API call
            $apiKey = 're_cGWz69EG_2UiBPJUf31QfH8wNvYSty1oX';
            $url = 'https://api.resend.com/emails';
            
            $data = [
                'from' => 'onboarding@resend.dev',
                'to' => [$email],
                'subject' => 'Test Email - Foundation Digital Platform',
                'html' => '<h1>Test Email</h1><p>This is a test email from Foundation Digital Platform using Resend API!</p>'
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
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification for development
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                throw new \Exception('cURL Error: ' . $error);
            }
            
            if ($httpCode === 200) {
                $responseData = json_decode($response, true);
                $this->info('✅ Email sent successfully!');
                $this->info('Email ID: ' . ($responseData['id'] ?? 'Unknown'));
                $this->info('Check your email inbox for the test message!');
            } else {
                $this->error('❌ API Error: HTTP ' . $httpCode);
                $this->error('Response: ' . $response);
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to send email: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
