<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Http\Requests\UpdateCampaignStatusRequest;
use App\Http\Requests\UploadCampaignDescriptionImageRequest;
use App\Models\Campaign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class CampaignController extends Controller
{
    /**
     * Display a listing of campaigns.
     */
    public function index(Request $request): View
    {
        $query = Campaign::query();
        
        // Apply filters
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('short_description', 'like', '%' . $request->search . '%');
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('type')) {
            $query->where('campaign_type', $request->type);
        }
        
        if ($request->filled('featured')) {
            $query->where('is_featured', $request->featured == '1');
        }
        
        $campaigns = $query->latest()->paginate(6)->appends($request->query());
        
        // Calculate statistics
        $stats = [
            'total_campaigns' => Campaign::count(),
            'active_campaigns' => Campaign::where('status', 'active')->count(),
            'featured_campaigns' => Campaign::where('is_featured', true)->count(),
            'total_goal_amount' => Campaign::sum('goal_amount'),
            'total_raised_amount' => Campaign::sum('current_amount'),
        ];
        
        return view('admin.campaigns.index', compact('campaigns', 'stats'));
    }

    /**
     * Show the form for creating a new campaign.
     */
    public function create(): View
    {
        return view('admin.campaigns.create');
    }

    /**
     * Store a newly created campaign in storage.
     */
    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();

            // Always generate slug from campaign name
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $count = 2;
            while (Campaign::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            $validated['slug'] = $slug;
            
            // Set status based on button clicked, default to active
            $validated['status'] = $request->input('status', 'active');

            // Handle featured image upload
            if ($request->hasFile('featured_image')) {
                if (!Storage::disk('public')->exists('campaigns/featured')) {
                    Storage::disk('public')->makeDirectory('campaigns/featured');
                }
                $validated['featured_image'] = $request->file('featured_image')->store('campaigns/featured', 'public');
            }

            // Handle challenge image upload
            if ($request->hasFile('challenge_image')) {
                if (!Storage::disk('public')->exists('campaigns/challenge')) {
                    Storage::disk('public')->makeDirectory('campaigns/challenge');
                }
                $validated['challenge_image'] = $request->file('challenge_image')->store('campaigns/challenge', 'public');
            }

            // Set default current amount
            $validated['current_amount'] = 0;

            // Convert checkboxes to boolean
            $validated['is_featured'] = $request->has('is_featured');
            $validated['is_urgent'] = $request->has('is_urgent');

            $campaign = Campaign::create($validated);

            // Clear campaign caches
            Cache::forget('campaigns.featured');
            Cache::forget('campaigns.urgent');
            Cache::flush(); // Clear all campaign index caches

            $statusMessage = $validated['status'] === 'draft' 
                ? 'Campaign saved as draft successfully.' 
                : 'Campaign created and published successfully.';

            return redirect()->route('admin.campaigns.index')
                ->with('success', $statusMessage);
        
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Campaign creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create campaign. Please check system logs. Error: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified campaign.
     */
    public function show(Campaign $campaign): View
    {
        return view('admin.campaigns.show', compact('campaign'));
    }

    /**
     * Show the form for editing the specified campaign.
     */
    public function edit(Campaign $campaign): View
    {
        return view('admin.campaigns.edit', compact('campaign'));
    }

    /**
     * Update the specified campaign in storage.
     */
    public function update(UpdateCampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        try {
            $validated = $request->validated();

            // Always generate slug from campaign name
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $count = 2;
            while (Campaign::where('slug', $slug)->where('id', '!=', $campaign->id)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            $validated['slug'] = $slug;
            
            // Set status based on button clicked, default to active
            $validated['status'] = $request->input('status', 'active');

            // Handle featured image upload (takes precedence over removal)
            if ($request->hasFile('featured_image')) {
                // Delete old image
                if ($campaign->featured_image) {
                    Storage::disk('public')->delete($campaign->featured_image);
                }
                
                if (!Storage::disk('public')->exists('campaigns/featured')) {
                    Storage::disk('public')->makeDirectory('campaigns/featured');
                }
                $validated['featured_image'] = $request->file('featured_image')->store('campaigns/featured', 'public');
            }
            // Handle featured image removal (only if no new file is uploaded)
            elseif ($request->has('remove_featured_image') && $request->input('remove_featured_image') == '1') {
                // Delete old image from storage
                if ($campaign->featured_image) {
                    Storage::disk('public')->delete($campaign->featured_image);
                }
                $validated['featured_image'] = null;
            }

            // Handle challenge image upload (takes precedence over removal)
            if ($request->hasFile('challenge_image')) {
                // Delete old image
                if ($campaign->challenge_image) {
                    Storage::disk('public')->delete($campaign->challenge_image);
                }

                if (!Storage::disk('public')->exists('campaigns/challenge')) {
                    Storage::disk('public')->makeDirectory('campaigns/challenge');
                }
                $validated['challenge_image'] = $request->file('challenge_image')->store('campaigns/challenge', 'public');
            }
            // Handle challenge image removal (only if no new file is uploaded)
            elseif ($request->has('remove_challenge_image') && $request->input('remove_challenge_image') == '1') {
                // Delete old image from storage
                if ($campaign->challenge_image) {
                    Storage::disk('public')->delete($campaign->challenge_image);
                }
                $validated['challenge_image'] = null;
            }

            // Convert checkboxes to boolean
            $validated['is_featured'] = $request->has('is_featured');
            $validated['is_urgent'] = $request->has('is_urgent');

            $campaign->update($validated);

            // Clear campaign caches
            Cache::forget('campaigns.featured');
            Cache::forget('campaigns.urgent');
            Cache::flush(); // Clear all campaign index caches

            $statusMessage = $validated['status'] === 'draft' 
                ? 'Campaign saved as draft successfully.' 
                : 'Campaign updated and published successfully.';

            return redirect()->route('admin.campaigns.index')
                ->with('success', $statusMessage);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Campaign update failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update campaign. Please check system logs. Error: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified campaign from storage.
     */
    public function destroy(Campaign $campaign): RedirectResponse
    {
        // Delete associated images
        if ($campaign->featured_image) {
            Storage::disk('public')->delete($campaign->featured_image);
        }
        

        $campaign->delete();

        // Clear campaign caches
        Cache::forget('campaigns.featured');
        Cache::forget('campaigns.urgent');
        Cache::flush(); // Clear all campaign index caches

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign deleted successfully.');
    }

    /**
     * Toggle campaign status.
     */
    public function toggleStatus(Campaign $campaign): RedirectResponse
    {
        $newStatus = $campaign->status === 'active' ? 'paused' : 'active';
        $campaign->update(['status' => $newStatus]);

        // Clear campaign caches
        Cache::forget('campaigns.featured');
        Cache::forget('campaigns.urgent');
        Cache::flush(); // Clear all campaign index caches

        return redirect()->back()
            ->with('success', "Campaign status updated to {$newStatus}.");
    }

    /**
     * Update campaign status and flags only.
     */
    public function updateStatus(UpdateCampaignStatusRequest $request, Campaign $campaign): RedirectResponse
    {
        $validated = $request->validated();

        // Convert checkboxes to boolean
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_urgent'] = $request->has('is_urgent');

        $campaign->update($validated);

        // Clear campaign caches
        Cache::forget('campaigns.featured');
        Cache::forget('campaigns.urgent');
        Cache::flush(); // Clear all campaign index caches

        return redirect()->back()
            ->with('success', 'Campaign status updated successfully.');
    }

    /**
     * Handle image uploads from the WYSIWYG editor for campaign description.
     */
    public function uploadDescriptionImage(UploadCampaignDescriptionImageRequest $request): JsonResponse
    {
        $path = $request->file('image')->store('campaigns/description', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
            'path' => $path,
        ]);
    }
}
