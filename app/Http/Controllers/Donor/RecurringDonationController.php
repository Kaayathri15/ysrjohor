<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use Illuminate\Support\Facades\Auth;
use App\Services\KiplePayService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionCancelled;

class RecurringDonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user->donor) {
            return redirect()->route('donor.profile.create');
        }

        $donations = Donation::where('donor_id', $user->donor->id)
            ->where('donation_type', 'recurring')
            ->whereNull('parent_id') // Only parent subscriptions
            ->where('recurring_status', '!=', 'pending_authorization')
            ->with(['campaign'])
            ->latest()
            ->paginate(15);

        return view('donor.recurring-donations.index', compact('donations'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = Auth::user();
        if (!$user->donor) {
            abort(403, 'Donor profile not found.');
        }

        $donation = Donation::with(['campaign', 'children'])
            ->where('donor_id', $user->donor->id)
            ->where('donation_type', 'recurring')
            ->findOrFail($id);
            
        // Calculate stats
        $totalCollected = $donation->children()->where('status', 'completed')->sum('amount');
        $successfulCycles = $donation->children()->where('status', 'completed')->count();

        return view('donor.recurring-donations.show', compact('donation', 'totalCollected', 'successfulCycles'));
    }

    /**
     * Cancel the subscription.
     */
    public function stop(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->donor) {
            abort(403);
        }

        $donation = Donation::where('donor_id', $user->donor->id)
            ->where('donation_type', 'recurring')
            ->findOrFail($id);

        if ($donation->recurring_status !== 'active') {
             return back()->with('error', 'Subscription is not active.');
        }

        $token = $donation->recurring_reference ?? $donation->payment_reference;

        if (!$token) {
            return back()->with('error', 'No recurring token found for this subscription. Cannot cancel via gateway.');
        }

        try {
            $kipleService = app(KiplePayService::class);
            $response = $kipleService->cancelRecurringPayment($token);

            if (isset($response['error']) || (isset($response['success']) && !$response['success'])) {
                 $errorMsg = $response['error'] ?? 'Unknown error';
                 
                 Log::error('KiplePay Cancellation Failed for Donation ' . $id, (array)$response);
                 return back()->with('error', 'Could not cancel at gateway: ' . $errorMsg);
            }

            $donation->update([
                'recurring_status' => 'cancelled',
                'recurring_end_date' => now(),
            ]);

            if ($donation->donor && $donation->donor->email) {
                Mail::to($donation->donor->email)
                    ->send(new SubscriptionCancelled($donation));
            }

            return back()->with('success', 'Your subscription has been cancelled successfully. A confirmation email has been sent.');

        } catch (\Exception $e) {
            Log::error('Subscription Cancellation Exception (Donor): ' . $e->getMessage());
            return back()->with('error', 'An error occurred while communicating with the payment gateway. Please try again later.');
        }
    }
}
