<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentMethodController extends Controller
{
    /**
     * Display a listing of payment methods.
     */
    public function index(Request $request)
    {
        $query = PaymentMethod::query();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
    }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'enabled') {
                $query->where('is_enabled', true);
            } elseif ($request->status === 'disabled') {
                $query->where('is_enabled', false);
            }
        }

        // Filter by popular
        if ($request->filled('popular')) {
            $query->where('is_popular', $request->boolean('popular'));
        }

        // Search by name or code
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Get statistics
        $stats = [
            'total_methods' => PaymentMethod::count(),
            'enabled_methods' => PaymentMethod::where('is_enabled', true)->count(),
            'disabled_methods' => PaymentMethod::where('is_enabled', false)->count(),
            'popular_methods' => PaymentMethod::where('is_popular', true)->count(),
            'total_transactions' => Payment::where('status', 'completed')->count(),
            'total_volume' => Payment::where('status', 'completed')->sum('amount'),
            'top_method' => PaymentMethod::orderBy('usage_count', 'desc')->first(),
            'categories' => PaymentMethod::select('category', DB::raw('count(*) as count'))
                ->groupBy('category')
                ->pluck('count', 'category'),
        ];

        // Group methods by category for display with proper ordering
        // Define category display order
        $categoryOrder = ['cards', 'e_wallets'];
        
        // Show all methods (not filtered by query - that's just for search/filter)
        $allMethods = PaymentMethod::orderBy('display_order')->orderBy('name')->get();
        $groupedMethods = $allMethods->groupBy('category');
        
        // Combine online_banking and fpx_banks into 'banking'
        $combinedBanking = collect();
        if ($groupedMethods->has('online_banking')) {
            $combinedBanking = $combinedBanking->merge($groupedMethods->get('online_banking'));
        }
        if ($groupedMethods->has('fpx_banks')) {
            $combinedBanking = $combinedBanking->merge($groupedMethods->get('fpx_banks'));
        }
        
        // Combine qr and other into 'other_methods'
        $combinedOther = collect();
        if ($groupedMethods->has('qr')) {
            $combinedOther = $combinedOther->merge($groupedMethods->get('qr'));
        }
        if ($groupedMethods->has('other')) {
            $combinedOther = $combinedOther->merge($groupedMethods->get('other'));
        }
        
        // Build sorted grouped methods with combined categories
        $sortedGroupedMethods = collect();
        foreach ($categoryOrder as $category) {
            if ($groupedMethods->has($category)) {
                $sortedGroupedMethods->put($category, $groupedMethods->get($category));
            }
    }

        // Add combined banking category
        if ($combinedBanking->count() > 0) {
            $sortedGroupedMethods->put('banking', $combinedBanking);
        }
        
        // Add combined other methods category
        if ($combinedOther->count() > 0) {
            $sortedGroupedMethods->put('other_methods', $combinedOther);
        }
        
        // Add any remaining categories not in the order list
        foreach ($groupedMethods as $category => $methods) {
            if (!in_array($category, ['cards', 'e_wallets', 'online_banking', 'fpx_banks', 'qr', 'other'])) {
                $sortedGroupedMethods->put($category, $methods);
            }
        }
        
        $groupedMethods = $sortedGroupedMethods;
        
        // Apply query filters if they exist
        if ($request->filled('category') || $request->filled('status') || $request->filled('popular') || $request->filled('search')) {
            $paymentMethods = $query->orderBy('display_order')->orderBy('name')->get();
            $filteredGrouped = $paymentMethods->groupBy('category');
            
            // Combine filtered categories too
            $filteredBanking = collect();
            if ($filteredGrouped->has('online_banking')) {
                $filteredBanking = $filteredBanking->merge($filteredGrouped->get('online_banking'));
            }
            if ($filteredGrouped->has('fpx_banks')) {
                $filteredBanking = $filteredBanking->merge($filteredGrouped->get('fpx_banks'));
            }
            
            $filteredOther = collect();
            if ($filteredGrouped->has('qr')) {
                $filteredOther = $filteredOther->merge($filteredGrouped->get('qr'));
            }
            if ($filteredGrouped->has('other')) {
                $filteredOther = $filteredOther->merge($filteredGrouped->get('other'));
            }
            
            // Build sorted filtered groups
            $sortedFiltered = collect();
            foreach ($categoryOrder as $category) {
                if ($filteredGrouped->has($category)) {
                    $sortedFiltered->put($category, $filteredGrouped->get($category));
                }
            }
            if ($filteredBanking->count() > 0) {
                $sortedFiltered->put('banking', $filteredBanking);
            }
            if ($filteredOther->count() > 0) {
                $sortedFiltered->put('other_methods', $filteredOther);
            }
            foreach ($filteredGrouped as $category => $methods) {
                if (!in_array($category, ['cards', 'e_wallets', 'online_banking', 'fpx_banks', 'qr', 'other'])) {
                    $sortedFiltered->put($category, $methods);
                }
            }
            $groupedMethods = $sortedFiltered;
        } else {
            $paymentMethods = $allMethods;
        }

        // Get categories for filter
        $categories = config('payment_methods.categories', []);

        return view('admin.payment-methods.index', compact(
            'groupedMethods',
            'paymentMethods',
            'stats',
            'categories'
        ));
    }

    /**
     * Display the specified payment method (for AJAX requests).
     */
    public function show(PaymentMethod $paymentMethod)
    {
        try {
            return response()->json([
                'id' => $paymentMethod->id,
                'code' => $paymentMethod->code,
                'name' => $paymentMethod->name,
                'category' => $paymentMethod->category,
                'icon' => $paymentMethod->icon,
                'description' => $paymentMethod->description,
                'is_enabled' => $paymentMethod->is_enabled,
                'is_popular' => $paymentMethod->is_popular,
                'display_order' => $paymentMethod->display_order,
                'fee_type' => $paymentMethod->fee_type,
                'fee_amount' => $paymentMethod->fee_amount,
                'usage_count' => $paymentMethod->usage_count,
                'total_amount' => $paymentMethod->total_amount,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve payment method', [
                'method_id' => $paymentMethod->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve payment method details.',
            ], 500);
        }
    }

    /**
     * Toggle payment method status
     */
    public function toggleStatus(Request $request, PaymentMethod $paymentMethod)
    {
        try {
            $paymentMethod->toggleStatus();
            
            $status = $paymentMethod->is_enabled ? 'enabled' : 'disabled';
            
            Log::info('Payment method status toggled', [
                'method_id' => $paymentMethod->id,
                'code' => $paymentMethod->code,
                'status' => $status,
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => "Payment method {$status} successfully.",
                'is_enabled' => $paymentMethod->is_enabled,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to toggle payment method status', [
                'method_id' => $paymentMethod->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update payment method status.',
            ], 500);
        }
    }

    /**
     * Bulk update payment methods
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'action' => 'required|in:enable,disable,toggle_popular',
            'method_ids' => 'required|array',
            'method_ids.*' => 'exists:payment_methods,id',
        ]);

        try {
            $methods = PaymentMethod::whereIn('id', $request->method_ids)->get();
            $updated = 0;

            foreach ($methods as $method) {
                switch ($request->action) {
                    case 'enable':
                        $method->update(['is_enabled' => true]);
                        break;
                    case 'disable':
                        $method->update(['is_enabled' => false]);
                        break;
                    case 'toggle_popular':
                        $method->update(['is_popular' => !$method->is_popular]);
                        break;
                }
                $updated++;
            }

            Log::info('Bulk payment methods update', [
                'action' => $request->action,
                'count' => $updated,
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => "Successfully {$request->action}d {$updated} payment method(s).",
                'updated' => $updated,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to bulk update payment methods', [
                'action' => $request->action,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update payment methods.',
            ], 500);
        }
    }

    /**
     * Update payment method
     */
    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $request->validate([
            'is_enabled' => 'sometimes|boolean',
            'is_popular' => 'sometimes|boolean',
            'display_order' => 'sometimes|integer|min:0',
            'description' => 'nullable|string|max:500',
            'fee_type' => 'nullable|in:percentage,fixed',
            'fee_amount' => 'nullable|numeric|min:0',
        ]);

        try {
            $updateData = $request->only([
                'is_enabled',
                'is_popular',
                'display_order',
                'fee_type',
            ]);
            
            // Handle description separately to allow null
            if ($request->has('description')) {
                $updateData['description'] = $request->description ? trim($request->description) : null;
    }

            // Handle fee_amount separately - set to null if fee_type is empty
            if ($request->filled('fee_type') && $request->filled('fee_amount')) {
                $updateData['fee_amount'] = $request->fee_amount;
            } else {
                $updateData['fee_type'] = null;
                $updateData['fee_amount'] = null;
            }
            
            $paymentMethod->update($updateData);

            Log::info('Payment method updated', [
                'method_id' => $paymentMethod->id,
                'code' => $paymentMethod->code,
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment method updated successfully.',
                'method' => $paymentMethod->fresh(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update payment method', [
                'method_id' => $paymentMethod->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update payment method.',
            ], 500);
        }
    }

    /**
     * Update display order
     */
    public function updateOrder(Request $request)
    {
        $request->validate([
            'orders' => 'required|array',
            'orders.*.id' => 'required|exists:payment_methods,id',
            'orders.*.order' => 'required|integer|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                foreach ($request->orders as $orderData) {
                    PaymentMethod::where('id', $orderData['id'])
                        ->update(['display_order' => $orderData['order']]);
                }
            });

            Log::info('Payment methods order updated', [
                'count' => count($request->orders),
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Display order updated successfully.',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update payment methods order', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update display order.',
            ], 500);
        }
    }

    /**
     * Get payment method statistics
     */
    public function statistics()
    {
        $stats = [
            'by_category' => PaymentMethod::select('category', DB::raw('count(*) as count'))
                ->groupBy('category')
                ->get()
                ->pluck('count', 'category'),
            'by_status' => [
                'enabled' => PaymentMethod::where('is_enabled', true)->count(),
                'disabled' => PaymentMethod::where('is_enabled', false)->count(),
            ],
            'top_methods' => PaymentMethod::orderBy('usage_count', 'desc')
                ->limit(10)
                ->get(['code', 'name', 'usage_count', 'total_amount']),
            'recent_usage' => Payment::select('payment_method', DB::raw('count(*) as count'))
                ->where('status', 'completed')
                ->where('created_at', '>=', now()->subDays(30))
                ->groupBy('payment_method')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
        ];

        return response()->json($stats);
    }

    /**
     * Sync payment methods from config
     */
    public function sync()
    {
        try {
            $seeder = new \Database\Seeders\PaymentMethodSeeder();
            $seeder->run();

            return response()->json([
                'success' => true,
                'message' => 'Payment methods synced successfully.',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to sync payment methods', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to sync payment methods.',
            ], 500);
        }
    }
}
