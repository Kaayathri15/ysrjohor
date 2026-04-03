<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Donor;
use Illuminate\Support\Facades\Auth;

class CampaignController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $donor = $user->donor;

        if (!$donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile first.');
        }

        // Get campaigns that the donor has supported
        $supported_campaigns = Campaign::whereHas('donations', function($query) use ($donor) {
            $query->where('donor_id', $donor->id);
        })
        ->withCount(['donations' => function($query) use ($donor) {
            $query->where('donor_id', $donor->id);
        }])
        ->withSum(['donations' => function($query) use ($donor) {
            $query->where('donor_id', $donor->id);
        }], 'amount')
        ->orderBy('donations_sum_amount', 'desc')
        ->paginate(12);

        // Get suggested campaigns (active campaigns not yet supported)
        $suggested_campaigns = Campaign::where('status', 'active')
            ->whereDoesntHave('donations', function($query) use ($donor) {
                $query->where('donor_id', $donor->id);
            })
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('donor.campaigns.index', compact('supported_campaigns', 'suggested_campaigns'));
    }

    public function show(Campaign $campaign)
    {
        $user = Auth::user();
        $donor = $user->donor;

        if (!$donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile first.');
        }

        // Get donor's donations to this campaign
        $donor_donations = Donation::where('donor_id', $donor->id)
            ->where('campaign_id', $campaign->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $total_donated = $donor_donations->sum('amount');

        return view('donor.campaigns.show', compact('campaign', 'donor_donations', 'total_donated'));
    }
}

