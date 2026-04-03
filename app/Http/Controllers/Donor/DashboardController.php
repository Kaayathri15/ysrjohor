<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Campaign;
use App\Models\Donor;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $donor = $user->donor;

        if (!$donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile first.');
        }

        // Get donor-specific statistics
        $stats = [
            'total_donations' => Donation::where('donor_id', $donor->id)
                ->where('status', 'completed')
                ->sum('amount'),
            'donation_count' => Donation::where('donor_id', $donor->id)
                ->where('status', 'completed')
                ->count(),
            'pending_donations' => Donation::where('donor_id', $donor->id)
                ->where('status', 'pending')
                ->count(),
            'favorite_campaigns' => Campaign::whereHas('donations', function($query) use ($donor) {
                $query->where('donor_id', $donor->id);
            })->count(),
        ];

        // Get recent donations
        $recent_donations = Donation::with(['campaign'])
            ->where('donor_id', $donor->id)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get favorite campaigns (campaigns with most donations from this donor)
        $favorite_campaigns = Campaign::whereHas('donations', function($query) use ($donor) {
            $query->where('donor_id', $donor->id);
        })
        ->withCount(['donations' => function($query) use ($donor) {
            $query->where('donor_id', $donor->id);
        }])
        ->orderBy('donations_count', 'desc')
        ->limit(3)
        ->get();

        // Get monthly donation chart data for this donor
        $monthly_donations = Donation::where('donor_id', $donor->id)
            ->where('status', 'completed')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(amount) as total'))
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Get active campaigns that the donor hasn't donated to yet
        $suggested_campaigns = Campaign::where('status', 'active')
            ->whereDoesntHave('donations', function($query) use ($donor) {
                $query->where('donor_id', $donor->id);
            })
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        // Get upcoming events
        $upcoming_events = Event::where('start_date', '>=', now())
            ->where('status', 'published')
            ->orderBy('start_date', 'asc')
            ->limit(3)
            ->get();

        return view('donor.dashboard', compact(
            'stats', 
            'recent_donations', 
            'favorite_campaigns', 
            'monthly_donations',
            'suggested_campaigns',
            'upcoming_events',
            'donor'
        ));
    }
}

