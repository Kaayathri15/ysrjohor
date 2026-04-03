<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class TestSimpleEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:simple-email {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test simple email sending without PDF';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info('Testing email configuration...');
        $this->info('Mail driver: ' . config('mail.default'));
        $this->info('Mail host: ' . config('mail.mailers.smtp.host'));
        $this->info('Mail port: ' . config('mail.mailers.smtp.port'));
        $this->info('Mail from: ' . config('mail.from.address'));
        
        try {
            // Test simple email
            Mail::raw('This is a test email from Foundation Digital Platform.', function ($message) use ($email) {
                $message->to($email)
                        ->subject('Test Email - Foundation Digital Platform');
            });
            
            $this->info('✅ Simple email sent successfully to ' . $email);
            
            // Check if using log driver
            if (config('mail.default') === 'log') {
                $this->warn('⚠️  Using LOG driver - email was logged, not actually sent');
                $this->info('Check storage/logs/laravel.log for the email content');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Failed to send email: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
}

