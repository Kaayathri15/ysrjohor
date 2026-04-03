<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Donor;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class DonationController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $donor = $user->donor;

        if (!$donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile first.');
        }

        // Show only transactions (one-time donations and recurring charges)
        // Exclude draft donations
        $donations = Donation::with(['campaign'])
            ->where('donor_id', $donor->id)
            ->where('donation_type', '!=', 'recurring')
            ->where('status', '!=', 'pending_authorization')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('donor.donations.index', compact('donations'));
    }

    public function show(Donation $donation)
    {
        $user = Auth::user();
        $donor = $user->donor;

        // Check if the donation belongs to this donor
        if ($donation->donor_id !== $donor->id) {
            abort(403, 'Unauthorized access to donation details.');
        }

        $donation->load(['campaign', 'donor']);

        // Load related payments similar to admin page
        $payments = \App\Models\Payment::where('donation_id', $donation->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('donor.donations.show', compact('donation', 'payments'));
    }

    /**
     * Download PDF receipt for the authenticated donor's donation
     */
    public function downloadReceipt(Donation $donation)
    {
        $user = Auth::user();
        $donor = $user->donor;

        // Ensure the donation belongs to this donor
        if ($donation->donor_id !== $donor->id) {
            abort(403, 'Unauthorized access to donation receipt.');
        }

        if ($donation->status !== 'completed') {
            abort(400, 'Receipt is only available for completed donations.');
        }

        $pdf = Pdf::loadView('emails.donation-receipt-pdf', [
            'donation' => $donation->load(['campaign', 'donor']),
            'donor' => $donor,
        ]);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'donation-receipt-' . ($donation->receipt_number ?? $donation->id) . '.pdf';
        return $pdf->download($filename);
    }
}

