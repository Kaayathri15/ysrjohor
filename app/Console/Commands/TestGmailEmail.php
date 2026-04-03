<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestGmailEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:gmail-email {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Gmail SMTP email sending';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info('Testing Gmail SMTP email configuration...');
        $this->info('Mail driver: ' . config('mail.default'));
        $this->info('Mail host: ' . config('mail.mailers.smtp.host'));
        $this->info('Mail port: ' . config('mail.mailers.smtp.port'));
        $this->info('From address: ' . config('mail.from.address'));
        
        try {
            // Test simple email
            Mail::raw('This is a test email from Foundation Digital Platform using Gmail SMTP!', function ($message) use ($email) {
                $message->to($email)
                        ->subject('Test Email - Foundation Digital Platform (Gmail SMTP)');
            });
            
            $this->info('✅ Gmail SMTP email sent successfully to ' . $email);
            $this->info('Check your email inbox for the test message!');
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to send email: ' . $e->getMessage());
            
            if (strpos($e->getMessage(), 'Authentication') !== false) {
                $this->warn('⚠️  Authentication failed. You need to:');
                $this->info('1. Enable 2-Factor Authentication on your Gmail account');
                $this->info('2. Generate an App Password:');
                $this->info('   - Go to Google Account Settings');
                $this->info('   - Security → 2-Step Verification → App passwords');
                $this->info('   - Generate password for "Mail"');
                $this->info('3. Update MAIL_PASSWORD in .env with the 16-character app password');
            }
            
            return 1;
        }
        
        return 0;
    }
}
