<?php

namespace App\Http\Controllers\Admin;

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
        // Get dashboard statistics
        $stats = [
            'total_donations' => Donation::whereIn('status', ['completed', 'success'])->sum('amount'),
            'total_donors' => Donor::count(),
            'total_campaigns' => Campaign::count(),
            'active_campaigns' => Campaign::where('status', 'active')->count(),
            'total_events' => Event::count(),
            'total_volunteers' => Donor::count(),
            'pending_messages' => ContactMessage::where('status', 'new')->count(),
        ];

        // Get recent donations
        $recent_donations = Donation::with(['donor', 'campaign'])
            ->whereIn('status', ['completed', 'success'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get campaign progress
        $campaigns = Campaign::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get monthly donation chart data
        $monthly_donations = Donation::where('status', 'completed')
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(amount) as total'))
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_donations', 'campaigns', 'monthly_donations'));
    }
}
