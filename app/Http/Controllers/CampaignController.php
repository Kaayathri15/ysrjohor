<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\View\View;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    /**
     * Display a listing of active campaigns.
     */
    public function index(): View
    {
        $cacheKey = 'campaigns.index.' . md5(request()->getQueryString());
        
        $campaigns = \Illuminate\Support\Facades\Cache::remember($cacheKey, 1800, function () {
            return Campaign::where('status', 'active')
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->with(['donations' => function($query) {
                    $query->select('id', 'campaign_id', 'amount', 'status');
                }])
                ->latest()
                ->paginate(6);
        });

        return view('campaigns.index', compact('campaigns'));
    }

    /**
     * Display the specified campaign.
     */
    public function show(string $slug): View
    {
        $campaign = Campaign::where('slug', $slug)
            ->where('status', 'active')
            ->with(['comments' => function($query) {
                $query->where('is_approved', true)->latest();
            }])
            ->firstOrFail();

        // Get recent donations for this campaign
        $recentDonations = $campaign->donations()
            ->with('donor')
            ->latest()
            ->limit(6)
            ->get();

        // Load latest posts for sidebar (if blog exists)
        $latestPosts = \App\Models\BlogPost::query()
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        // Load latest campaigns as a fallback (exclude current)
        $latestCampaigns = Campaign::where('status', 'active')
            ->where('id', '!=', $campaign->id)
            ->with(['donations' => function($query) {
                $query->select('id', 'campaign_id', 'amount', 'status');
            }])
            ->latest()
            ->limit(3)
            ->get();

        return view('campaigns.show', compact('campaign', 'recentDonations', 'latestPosts', 'latestCampaigns'));
    }

    /**
     * Display featured campaigns for homepage.
     */
    public function featured(): \Illuminate\Database\Eloquent\Collection
    {
        return \Illuminate\Support\Facades\Cache::remember('campaigns.featured', 3600, function () {
            return Campaign::where('status', 'active')
                ->where('is_featured', true)
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->with(['donations' => function($query) {
                    $query->select('id', 'campaign_id', 'amount', 'status');
                }])
                ->latest()
                ->limit(6)
                ->get();
        });
    }

    /**
     * Display urgent campaigns.
     */
    public function urgent(): \Illuminate\Database\Eloquent\Collection
    {
        return \Illuminate\Support\Facades\Cache::remember('campaigns.urgent', 3600, function () {
            return Campaign::where('status', 'active')
                ->where('is_urgent', true)
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->with(['donations' => function($query) {
                    $query->select('id', 'campaign_id', 'amount', 'status');
                }])
                ->latest()
                ->limit(3)
                ->get();
        });
    }

    /**
     * Display campaign preview for admin (shows all campaigns regardless of status).
     */
    public function adminPreview(string $slug): View
    {
        $campaign = Campaign::where('slug', $slug)
            ->with(['comments' => function($query) {
                $query->where('is_approved', true)->latest();
            }])
            ->firstOrFail();

        // Get recent donations for this campaign
        $recentDonations = $campaign->donations()
            ->with('donor')
            ->latest()
            ->limit(6)
            ->get();

        return view('campaigns.show', compact('campaign', 'recentDonations'));
    }
}
