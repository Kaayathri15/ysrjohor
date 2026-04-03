<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use App\Services\KiplePayService;

class RecurringDonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch only Parent Recurring Donations
        // Condition: donation_type = 'recurring' AND parent_id IS NULL (or is parent logic)
        // Based on our implementation, the PARENT has 'recurring' type.
        // The children are 'one_time' type but have parent_id set.
        
        $donations = Donation::where('donation_type', 'recurring')
            ->whereNull('parent_id') // Ensure we only get parents
            ->where('recurring_status', '!=', 'pending_authorization') // Hide incomplete setups
            ->with(['donor', 'campaign'])
            ->latest()
            ->paginate(15);

        return view('admin.recurring-donations.index', compact('donations'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $donation = Donation::with(['donor', 'campaign', 'children'])
            ->where('donation_type', 'recurring')
            ->findOrFail($id);
            
        // Calculate stats
        $totalCollected = $donation->children()->where('status', 'completed')->sum('amount');
        $successfulCycles = $donation->children()->where('status', 'completed')->count();
        
        return view('admin.recurring-donations.show', compact('donation', 'totalCollected', 'successfulCycles'));
    }

    /**
     * Update the recurrence status (Stop/Cancel).
     */
    public function stop(Request $request, string $id)
    {
        $donation = Donation::findOrFail($id);
        
        if ($donation->donation_type !== 'recurring') {
            return back()->with('error', 'This is not a recurring donation.');
        }

        // According to API Doc v1.3.1, cancellation requires 'unique_user_id'.
        // This corresponds to the reference we sent during creation (payment_reference or recurring_reference).
        // NOT the internal 'recurring_token' from KiplePay.
        $token = $donation->recurring_reference ?? $donation->payment_reference;
        
        // If we want to be safe, we can try to pass both or check which one matches 'unique_user_id' used at creation.
        // Usually payment_reference is the unique_user_id.

        if (!$token) {
            return back()->with('error', 'No recurring token found for this subscription. Cannot cancel via gateway.');
        }

        try {
            // 1. Call Payment Gateway
            $kipleService = app(KiplePayService::class);
            $response = $kipleService->cancelRecurringContract($token);

            \Illuminate\Support\Facades\Log::info('Admin Stop Recurring Response', ['id' => $id, 'response' => $response]);

            // Check response status
            if (isset($response['error']) || (isset($response['success']) && !$response['success'])) {
                 $errorMsg = $response['error'] ?? 'Unknown error';
                 
                 // If the error is an HTML page (server error) or 500, we might want to allow local cancel with warning
                 // Check if body content looks like HTML
                 $isHtmlError = isset($response['body']) && strpos($response['body'], '<html') !== false;
                 
                 if ($isHtmlError) {
                     \Illuminate\Support\Facades\Log::warning('KiplePay Gateway Error (HTML Response). Forcing local cancellation.', ['id' => $id]);
                     // Proceed, but will flash warning at the end
                     session()->flash('warning', 'Subscription cancelled locally, but gateway returned a system error. Please verify manually.');
                 } else {
                     \Illuminate\Support\Facades\Log::error('KiplePay Cancellation Failed for Donation ' . $id, (array)$response);
                     return back()->with('error', 'Could not cancel at gateway: ' . $errorMsg);
                 }
            }

            // 2. Update Local Record
            $donation->update([
                'recurring_status' => 'cancelled',
                'recurring_end_date' => now(),
            ]);

            // 3. Send Email Notification
            if ($donation->donor && $donation->donor->email) {
                \Illuminate\Support\Facades\Mail::to($donation->donor->email)
                    ->send(new \App\Mail\SubscriptionCancelled($donation));
            }

            return back()->with('success', 'Recurring donation has been stopped successfully and user notified.');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Subscription Cancellation Exception: ' . $e->getMessage());
            return back()->with('error', 'An error occurred while communicating with the payment gateway: ' . $e->getMessage());
        }
    }

}
