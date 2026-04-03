<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Requests\StoreDonationRequest;
use App\Http\Controllers\DonationController;
use Illuminate\Http\Request;

class TestDonationFlow extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:donation-flow {email} {amount=50.00}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the complete donation flow including email sending';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $amount = (float) $this->argument('amount');
        
        $this->info('Testing complete donation flow...');
        $this->info('Email: ' . $email);
        $this->info('Amount: $' . number_format($amount, 2));
        
        // Create a mock request
        $request = new Request([
            'first_name' => 'Test',
            'last_name' => 'Donor',
            'email' => $email,
            'amount' => $amount,
            'payment_method' => 'test',
            'message' => 'This is a test donation via command line.',
        ]);
        
        // Create the form request
        $formRequest = StoreDonationRequest::createFrom($request);
        $formRequest->setContainer(app());
        $formRequest->setRedirector(app('redirect'));
        
        // Create the controller and call store method
        $controller = new \App\Http\Controllers\DonationController();
        
        try {
            $response = $controller->store($formRequest);
            $responseData = json_decode($response->getContent(), true);
            
            if ($responseData['success']) {
                $this->info('✅ Donation created successfully!');
                $this->info('Response: ' . $responseData['message']);
            } else {
                $this->error('❌ Donation failed: ' . ($responseData['message'] ?? 'Unknown error'));
                return 1;
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Exception occurred: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
}

