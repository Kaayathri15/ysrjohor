<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestResendEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:resend-email {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Resend email sending';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info('Testing Resend email configuration...');
        $this->info('Mail driver: ' . config('mail.default'));
        $this->info('Resend key: ' . (config('services.resend.key') ? 'Set' : 'Not set'));
        $this->info('From address: ' . config('mail.from.address'));
        $this->info('From name: ' . config('mail.from.name'));
        
        try {
            // Test simple email
            Mail::raw('This is a test email from Foundation Digital Platform using Resend!', function ($message) use ($email) {
                $message->to($email)
                        ->subject('Test Email - Foundation Digital Platform (Resend)');
            });
            
            $this->info('✅ Resend email sent successfully to ' . $email);
            $this->info('Check your email inbox for the test message!');
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to send email: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
}
