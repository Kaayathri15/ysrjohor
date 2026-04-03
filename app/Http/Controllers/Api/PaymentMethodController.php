<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    /**
     * Get all enabled payment methods
     */
    public function index(Request $request): JsonResponse
    {
        $query = PaymentMethod::enabled();

        // Filter by category
        if ($request->has('category')) {
            $query->byCategory($request->category);
        }

        // Get popular methods only
        if ($request->boolean('popular')) {
            $query->popular();
        }

        $methods = $query->orderBy('display_order')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $methods,
        ]);
    }

    /**
     * Get payment method by code
     */
    public function show(string $code): JsonResponse
    {
        $method = PaymentMethod::where('code', $code)
            ->enabled()
            ->first();

        if (!$method) {
            return response()->json([
                'success' => false,
                'message' => 'Payment method not found or disabled',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $method,
        ]);
    }

    /**
     * Get methods grouped by category
     */
    public function byCategory(): JsonResponse
    {
        $methods = PaymentMethod::enabled()
            ->orderBy('display_order')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        $categories = config('payment_methods.categories', []);

        $grouped = [];
        foreach ($categories as $key => $label) {
            if ($methods->has($key)) {
                $grouped[$key] = [
                    'name' => $label,
                    'methods' => $methods[$key],
                ];
            }
        }

        return response()->json([
            'success' => true,
            'data' => $grouped,
        ]);
    }
}
