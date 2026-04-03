<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Campaign;
use App\Models\Donor;
use App\Models\Event;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function index()
    {
        // Get dashboard statistics (limited access)
        $stats = [
            'total_donations' => Donation::where('status', 'completed')->sum('amount'),
            'total_donors' => Donor::count(),
            'total_campaigns' => Campaign::count(),
            'active_campaigns' => Campaign::where('status', 'active')->count(),
            'total_events' => Event::count(),
            'total_volunteers' => Donor::count(),
            'pending_messages' => ContactMessage::where('status', 'new')->count(),
        ];

        // Get recent donations
        $recent_donations = Donation::with(['donor', 'campaign'])
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get campaign progress
        $campaigns = Campaign::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('management.dashboard', compact('stats', 'recent_donations', 'campaigns'));
    }
}
