<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDonationRequest;
use App\Http\Requests\ExportDonationsRequest;
use App\Models\Donation;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\KiplePayService;

class DonationController extends Controller
{
    public function __construct()
    {
        // Middleware is applied in routes
    }

    /**
     * Display a listing of donations.
     */
    public function index(Request $request): View
    {
        // Filter to show transactions (one-time donations and recurring charges)
        // We exclude online subscription contracts (recurring) to avoid duplicate rows once they start charging
        // But we INCLUDE offline recurring because they need manual processing in this list
        // And we always exclude draft donations ('pending_authorization').
        $query = Donation::with(['donor', 'campaign'])
            ->where('status', '!=', 'pending_authorization')
            ->where(function($q) {
                // Show all one-time donations (including recurring charges)
                $q->where('donation_type', '!=', 'recurring')
                  // OR show recurring headers EXCEPT online credit card ones (which wait for children)
                  ->orWhere('payment_method', '!=', 'credit');
            });

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by date range (Payment Date/Processed At for completed, Created At for others)
        if ($request->filled('date_from')) {
            $query->where(function($q) use ($request) {
                $q->whereDate('processed_at', '>=', $request->date_from)
                  ->orWhere(function($sq) use ($request) {
                      $sq->whereNull('processed_at')->whereDate('created_at', '>=', $request->date_from);
                  });
            });
        }
        if ($request->filled('date_to')) {
            $query->where(function($q) use ($request) {
                $q->whereDate('processed_at', '<=', $request->date_to)
                  ->orWhere(function($sq) use ($request) {
                      $sq->whereNull('processed_at')->whereDate('created_at', '<=', $request->date_to);
                  });
            });
        }

        // Search by donor name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('donor', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Statistics should match the listing's filters for consistency
        $statsQuery = clone $query;
        $stats = [
            'total_donations' => (clone $statsQuery)->count(),
            'completed_donations' => (clone $statsQuery)->where('status', 'completed')->count(),
            'pending_donations' => (clone $statsQuery)->where('status', 'pending')->count(),
            'total_amount' => (clone $statsQuery)->where('status', 'completed')->sum('amount'),
            'this_month' => (clone $statsQuery)->where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
        ];

        $donations = $query->orderByRaw('COALESCE(processed_at, created_at) DESC')->paginate(10);

        return view('admin.donations.index', compact('donations', 'stats'));
    }

    /**
     * Display the specified donation.
     */
    public function show(Donation $donation): View
    {
        $donation->load(['donor', 'campaign']);
        
        // Get related payments
        $payments = Payment::where('donation_id', $donation->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.donations.show', compact('donation', 'payments'));
    }

    /**
     * Update donation status and add admin notes.
     */
    public function update(UpdateDonationRequest $request, Donation $donation): RedirectResponse
    {
        $oldStatus = $donation->status;
        $newStatus = $request->status;

        $donation->update([
            'status' => $newStatus,
            'admin_notes' => $request->admin_notes,
            'processed_at' => $newStatus === 'completed' ? now() : null,
        ]);

        // If status changed to completed, trigger post-processing (campaign updates, etc.)
        if ($oldStatus !== 'completed' && $newStatus === 'completed') {
            $this->processCompletedDonation($donation);
        }

        return redirect()->route('admin.donations.show', $donation)
            ->with('success', 'Donation updated successfully.');
    }

    /**
     * Process donation when status changes to completed
     */
    private function processCompletedDonation(Donation $donation)
    {
        try {
            // Update donor statistics if not already done
            $donor = $donation->donor;
            if ($donor) {
                $this->updateDonorStatistics($donor, $donation->amount);
            }

            // Update campaign progress if not already done
            $this->updateCampaignProgress($donation);

            \Illuminate\Support\Facades\Log::info('Admin updated donation to completed status', [
                'donation_id' => $donation->id,
                'donor_id' => $donor?->id,
                'amount' => $donation->amount,
                'campaign_id' => $donation->campaign_id,
                'updated_by' => 'admin',
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to process completed donation in admin update', [
                'donation_id' => $donation->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Update donor statistics
     */
    private function updateDonorStatistics($donor, float $amount): void
    {
        $donor->increment('donation_count');
        $donor->increment('total_donated', $amount);
        $donor->update(['last_donation_at' => now()]);
    }

    /**
     * Update campaign progress for a donation
     */
    private function updateCampaignProgress(Donation $donation): void
    {
        if (!$donation->campaign_id) {
            return;
        }

        try {
            $paymentDetails = $donation->payment_details ?? [];
            $alreadyApplied = isset($paymentDetails['campaign_applied']) && $paymentDetails['campaign_applied'] === true;
            
            if (!$alreadyApplied) {
                $campaign = \App\Models\Campaign::find($donation->campaign_id);
                if ($campaign) {
                    $oldAmount = $campaign->current_amount;
                    $campaign->increment('current_amount', $donation->amount);
                    $newAmount = $campaign->fresh()->current_amount;
                    
                    $paymentDetails['campaign_applied'] = true;
                    $donation->update(['payment_details' => $paymentDetails]);
                    
                    \Illuminate\Support\Facades\Log::info('Campaign progress updated from admin status change', [
                        'campaign_id' => $donation->campaign_id,
                        'campaign_name' => $campaign->name,
                        'donation_id' => $donation->id,
                        'amount_added' => $donation->amount,
                        'old_campaign_amount' => $oldAmount,
                        'new_campaign_amount' => $newAmount,
                    ]);
                } else {
                    \Illuminate\Support\Facades\Log::warning('Campaign not found for donation during admin update', [
                        'campaign_id' => $donation->campaign_id,
                        'donation_id' => $donation->id,
                    ]);
                }
            } else {
                \Illuminate\Support\Facades\Log::info('Campaign progress update skipped during admin update (already applied)', [
                    'campaign_id' => $donation->campaign_id,
                    'donation_id' => $donation->id,
                ]);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to update campaign progress during admin update', [
                'donation_id' => $donation->id,
                'campaign_id' => $donation->campaign_id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Display transaction log (payments).
     */
    public function transactions(Request $request): View
    {
        $query = Payment::with(['donation']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by customer name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('reference', 'like', "%{$search}%");
            });
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(6);

        // Get statistics
        $stats = [
            'total_transactions' => Payment::count(),
            'completed_transactions' => Payment::where('status', 'completed')->count(),
            'pending_transactions' => Payment::where('status', 'pending')->count(),
            'failed_transactions' => Payment::where('status', 'failed')->count(),
            'total_amount' => Payment::where('status', 'completed')->sum('amount'),
            'this_month' => Payment::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
        ];

        return view('admin.donations.transactions', compact('transactions', 'stats'));
    }

    /**
     * Sync donation status with KiplePay latest payment status
     */
    public function syncStatus(Donation $donation, KiplePayService $kiplePayService): RedirectResponse
    {
        $payment = Payment::where('donation_id', $donation->id)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$payment) {
            return redirect()->back()->with('error', 'No payment found to sync for this donation.');
        }

        $response = $kiplePayService->queryPaymentStatus($payment->reference, number_format($payment->amount, 2, '.', ''));

        if (isset($response['error'])) {
            return redirect()->back()->with('error', 'Failed to query KiplePay: ' . $response['error']);
        }

        // Normalize keys to lower-case and check multiple common fields
        $lower = array_change_key_case($response, CASE_LOWER);
        $providerStatus = $lower['status']
            ?? $lower['returncode']
            ?? $lower['payment_status']
            ?? $lower['trxstatus']
            ?? $lower['transactionstatus']
            ?? ($lower['data']['status'] ?? null)
            ?? ($lower['result']['status'] ?? null);

        // If no status is returned from gateway, DO NOT update local status to pending.
        if (empty($providerStatus)) {
             return redirect()->back()->with('warning', 'Unable to retrieve status from KiplePay. Local status remains unchanged. (Empty Response)');
        }

        $mappedStatus = match ((string)$providerStatus) {
            '100', 'success', 'SUCCESS', 'completed' => 'completed',
            'E1', 'failed', 'FAIL', 'FAILED' => 'failed',
            'E2', 'aborted', 'ABORTED', 'cancelled', 'CANCELLED' => 'cancelled',
            'pending', 'PENDING' => 'pending',
            default => null, // Unknown status
        };

        if ($mappedStatus === null) {
             return redirect()->back()->with('warning', "KiplePay returned unknown status: '$providerStatus'. Local status unchanged.");
        }

        $payment->update([
            'status' => $mappedStatus,
            'response_data' => $response,
            'completed_at' => $mappedStatus === 'completed' ? now() : $payment->completed_at,
        ]);

        $donation->update([
            'status' => $mappedStatus,
            'payment_reference' => $payment->reference,
            'processed_at' => $mappedStatus === 'completed' ? now() : $donation->processed_at,
        ]);

        $snippet = substr(json_encode($response), 0, 240);
        return redirect()->back()->with('success', 'Status synchronized with KiplePay (' . strtoupper($mappedStatus) . '). Provider: ' . $snippet . (strlen(json_encode($response)) > 240 ? '…' : ''));
    }

    /**
     * Stop a recurring donation manually or via API
     */
    public function stopRecurring(Request $request, Donation $donation, KiplePayService $kiplePayService): RedirectResponse
    {
        if ($donation->type !== 'recurring') {
            return redirect()->back()->with('error', 'This is not a recurring donation.');
        }

        if ($donation->recurring_status !== 'active') {
             return redirect()->back()->with('error', 'Subscription is not active.');
        }

        $reason = $request->input('cancel_reason', 'Admin terminated subscription');

        try {
            // 1. Attempt to Cancel at Payment Gateway (if API supported)
            // KiplePay recurring usually allows cancellation via API or Merchant Portal.
            // We'll call the service method to attempt API cancellation.
            
            // We need the 'recurring_token' or 'payment_reference' to identify the contract.
            $token = $donation->recurring_token ?? $donation->recurring_reference; 
            
            if ($token) {
               $apiResult = $kiplePayService->cancelRecurringPayment($token);
                // We assume the service returns access boolean or array.
                // If API fail, we might still force local cancel if desired, or error.
                // For now, let's treat generic true/false.
                
                if (isset($apiResult['error']) || (isset($apiResult['success']) && !$apiResult['success'])) {
                     \Illuminate\Support\Facades\Log::warning('KiplePay Cancel Recurring Failed', [
                        'donation_id' => $donation->id,
                        'error' => $apiResult['error'] ?? 'Unknown error'
                    ]);
                    return redirect()->back()->with('error', 'Could not cancel at gateway');
                }
            }
            
            // 2. Update Local Status
            $donation->update([
                'recurring_status' => 'cancelled',
                'recurring_end_date' => now(), // Effective immediately
                'admin_notes' => $donation->admin_notes . "\n[Recurring Stopped]: " . $reason . " at " . now(),
            ]);
            
            return redirect()->back()->with('success', 'Recurring donation stopped successfully.');

        } catch (\Exception $e) {
             \Illuminate\Support\Facades\Log::error('Stop recurring exception', ['error' => $e->getMessage()]);
             return redirect()->back()->with('error', 'Failed to stop recurring: ' . $e->getMessage());
        }
    }

    /**
     * Download PDF receipt for a donation (admin access)
     */
    public function receipt(Donation $donation)
    {
        if ($donation->status !== 'completed') {
            abort(400, 'Receipt is only available for completed donations.');
        }

        $pdf = Pdf::loadView('emails.donation-receipt-pdf', [
            'donation' => $donation->load(['campaign', 'donor']),
            'donor' => $donation->donor,
        ]);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'donation-receipt-' . ($donation->receipt_number ?? $donation->id) . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Export donations by date range in PDF or CSV (Excel-friendly)
     */
    public function export(ExportDonationsRequest $request)
    {

        $validated = $request->validated();
        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;
        $format = $validated['format'] ?? 'pdf';
        $status = $validated['status'] ?? null;
        $paymentMethod = $validated['payment_method'] ?? null;

        $query = Donation::with(['donor', 'campaign'])->where('donation_type', '!=', 'recurring')->orderBy('created_at', 'desc');
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        if ($status) {
            $query->where('status', $status);
        }
        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }
        $donations = $query->get();

        if ($format === 'csv') {
            $filename = 'donations-report-' . now()->format('Ymd_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $columns = [
                'Receipt Number', 'Date', 'Donor Name', 'Donor Email', 'Campaign',
                'Amount', 'Payment Method', 'Status'
            ];

            $callback = function () use ($donations, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($donations as $d) {
                    fputcsv($file, [
                        $d->receipt_number,
                        ($d->processed_at ?? $d->created_at)->format('Y-m-d H:i'),
                        $d->donor ? ($d->donor->first_name . ' ' . $d->donor->last_name) : 'Anonymous',
                        $d->donor->email ?? 'N/A',
                        $d->campaign->name ?? 'N/A',
                        number_format($d->amount, 2),
                        $d->payment_method,
                        ucfirst($d->status),
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // Default PDF
        $pdf = Pdf::loadView('admin.donations.report-pdf', [
            'donations' => $donations,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('donations-report-' . now()->format('Ymd_His') . '.pdf');
    }
}
