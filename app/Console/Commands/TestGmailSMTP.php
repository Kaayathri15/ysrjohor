<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestGmailSMTP extends Command
{
    protected $signature = 'test:gmail-smtp {email}';
    protected $description = 'Test email delivery using Gmail SMTP';

    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Testing Gmail SMTP delivery to: {$email}");
        
        try {
            // Configure Gmail SMTP temporarily
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp' => [
                    'transport' => 'smtp',
                    'host' => 'smtp.gmail.com',
                    'port' => 587,
                    'encryption' => 'tls',
                    'username' => 'osama.imar191010@gmail.com', // Your Gmail
                    'password' => 'your_app_password', // You'll need to generate this
                    'timeout' => null,
                    'auth_mode' => null,
                ],
                'mail.from' => [
                    'address' => 'osama.imar191010@gmail.com',
                    'name' => 'Your Foundation',
                ],
            ]);
            
            Mail::raw('This is a test email from Gmail SMTP sent at ' . now()->format('Y-m-d H:i:s'), function ($message) use ($email) {
                $message->to($email)
                        ->subject('Test Email from Gmail SMTP');
            });
            
            $this->info("✅ Gmail SMTP email sent successfully!");
            $this->info("Check your inbox at: {$email}");
            
        } catch (\Exception $e) {
            $this->error("❌ Gmail SMTP failed: " . $e->getMessage());
            $this->info("Note: You need to:");
            $this->info("1. Enable 2-factor authentication on your Gmail");
            $this->info("2. Generate an App Password");
            $this->info("3. Update the password in this command");
        }
        
        return 0;
    }
}
