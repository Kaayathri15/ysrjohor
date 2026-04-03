<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Campaign;
use App\Models\Donor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $donor = $user->donor;

        if (!$donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile first.');
        }

        // Get donation statistics
        $stats = [
            'total_donated' => Donation::where('donor_id', $donor->id)
                ->where('status', 'completed')
                ->sum('amount'),
            'donation_count' => Donation::where('donor_id', $donor->id)
                ->where('status', 'completed')
                ->count(),
            'campaigns_supported' => Campaign::whereHas('donations', function($query) use ($donor) {
                $query->where('donor_id', $donor->id);
            })->count(),
        ];

        // Get monthly donation data for the current year
        $monthly_donations = Donation::where('donor_id', $donor->id)
            ->where('status', 'completed')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(amount) as total'))
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Get top campaigns by donation amount
        $top_campaigns = Campaign::whereHas('donations', function($query) use ($donor) {
            $query->where('donor_id', $donor->id);
        })
        ->withSum(['donations' => function($query) use ($donor) {
            $query->where('donor_id', $donor->id);
        }], 'amount')
        ->orderBy('donations_sum_amount', 'desc')
        ->limit(5)
        ->get();

        // Get donation history
        $donation_history = Donation::with(['campaign'])
            ->where('donor_id', $donor->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('donor.reports.index', compact(
            'stats',
            'monthly_donations',
            'top_campaigns',
            'donation_history'
        ));
    }
}


