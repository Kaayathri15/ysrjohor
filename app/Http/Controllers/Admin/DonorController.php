<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDonorRequest;
use App\Models\Donor;
use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function __construct()
    {
        // Middleware is applied in routes
    }

    /**
     * Display a listing of donors.
     */
    public function index(Request $request): View
    {
        $query = Donor::withCount(['donations as total_donations', 'donations as completed_donations' => function($q) {
            $q->where('status', 'completed');
        }]);

        // Filter by search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Filter by donation amount
        if ($request->filled('donation_range')) {
            switch ($request->donation_range) {
                case 'high':
                    $query->having('completed_donations', '>', 0)
                          ->orderBy('completed_donations', 'desc');
                    break;
                case 'medium':
                    $query->having('completed_donations', '>', 0)
                          ->having('completed_donations', '<=', 5);
                    break;
                case 'low':
                    $query->having('completed_donations', '=', 1);
                    break;
            }
        }

        $donors = $query->orderBy('created_at', 'desc')->paginate(6);

        // Get statistics
        $stats = [
            'total_donors' => Donor::count(),
            'active_donors' => Donor::where('is_active', true)->count(),
            'inactive_donors' => Donor::where('is_active', false)->count(),
            'total_donations_amount' => Donation::where('status', 'completed')->sum('amount'),
            'average_donation' => Donation::where('status', 'completed')->avg('amount'),
            'top_donor_amount' => Donor::withSum('donations', 'amount')
                ->whereHas('donations', function($q) {
                    $q->where('status', 'completed');
                })
                ->orderBy('donations_sum_amount', 'desc')
                ->first()?->donations_sum_amount ?? 0,
        ];

        return view('admin.donors.index', compact('donors', 'stats'));
    }

    /**
     * Display the specified donor.
     */
    public function show(Donor $donor): View
    {
        $donor->loadCount(['donations as total_donations', 'donations as completed_donations' => function($q) {
            $q->where('status', 'completed');
        }]);

        // Get donor's donations
        $donations = $donor->donations()
            ->with('campaign')
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        // Get donation statistics
        $donationStats = [
            'total_amount' => $donor->donations()->where('status', 'completed')->sum('amount'),
            'average_amount' => $donor->donations()->where('status', 'completed')->avg('amount'),
            'first_donation' => $donor->donations()->where('status', 'completed')->orderBy('created_at')->first(),
            'last_donation' => $donor->donations()->where('status', 'completed')->orderBy('created_at', 'desc')->first(),
            'monthly_donations' => $donor->donations()
                ->where('status', 'completed')
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
        ];

        return view('admin.donors.show', compact('donor', 'donations', 'donationStats'));
    }

    /**
     * Show the form for editing the specified donor.
     */
    public function edit(Donor $donor): View
    {
        return view('admin.donors.edit', compact('donor'));
    }

    /**
     * Update the specified donor.
     */
    public function update(UpdateDonorRequest $request, Donor $donor): RedirectResponse
    {
        $donor->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'postal_code' => $request->postal_code,
            'country' => $request->country,
            'is_active' => $request->boolean('is_active', true),
            'notes' => $request->notes,
        ]);

        if ($donor->user) {
            $userUpdates = [];
            if ($request->filled('password')) {
                $userUpdates['password'] = bcrypt($request->password);
            }
            $userUpdates['needs_password_change'] = $request->boolean('force_password_change');
            
            $donor->user->update($userUpdates);
        }

        return redirect()->route('admin.donors.show', $donor)
            ->with('success', 'Donor updated successfully.');
    }

    /**
     * Toggle donor active status.
     */
    public function toggleStatus(Donor $donor): RedirectResponse|JsonResponse
    {
        $donor->update(['is_active' => !$donor->is_active]);
        
        $status = $donor->is_active ? 'activated' : 'deactivated';
        
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Donor {$status} successfully.",
                'is_active' => $donor->is_active
            ]);
        }
        
        return redirect()->back()
            ->with('success', "Donor {$status} successfully.");
    }

    /**
     * Get donor statistics for dashboard.
     */
    public function getStats(): JsonResponse
    {
        $stats = [
            'total_donors' => Donor::count(),
            'active_donors' => Donor::where('is_active', true)->count(),
            'new_this_month' => Donor::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'top_donors' => Donor::withSum('donations', 'amount')
                ->whereHas('donations', function($q) {
                    $q->where('status', 'completed');
                })
                ->orderBy('donations_sum_amount', 'desc')
                ->limit(5)
                ->get(),
        ];

        return response()->json($stats);
    }
}
