<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Resend\Resend;

class TestResendDirect extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:resend-direct {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Resend email sending directly';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info('Testing Resend email directly...');
        
        try {
            $resend = Resend::client('re_cGWz69EG_2UiBPJUf31QfH8wNvYSty1oX');
            
            $result = $resend->emails->send([
                'from' => 'onboarding@resend.dev',
                'to' => $email,
                'subject' => 'Test Email - Foundation Digital Platform',
                'html' => '<h1>Test Email</h1><p>This is a test email from Foundation Digital Platform using Resend!</p>'
            ]);
            
            $this->info('✅ Email sent successfully!');
            $this->info('Email ID: ' . $result->id);
            $this->info('Check your email inbox for the test message!');
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to send email: ' . $e->getMessage());
            
            // Try with SSL verification disabled
            if (strpos($e->getMessage(), 'SSL certificate') !== false) {
                $this->warn('SSL certificate issue detected. This is common in development environments.');
                $this->info('For production, ensure proper SSL certificates are configured.');
            }
            
            return 1;
        }
        
        return 0;
    }
}
