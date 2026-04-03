<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DonorSecurity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to access the donor portal.');
        }

        $user = Auth::user();

        // Check if user has donor role
        if (!$user->hasRole('donor')) {
            // If user doesn't have donor role, redirect based on their actual role
            if ($user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->hasRole('management')) {
                return redirect()->route('management.dashboard');
            } else {
                return redirect()->route('login')->with('error', 'You do not have access to the donor portal.');
            }
        }

        // Check if user is active
        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Your account has been deactivated. Please contact support.');
        }

        // Check if user has a donor profile
        if (!$user->donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile to access the portal.');
        }

        // Check if donor profile is active
        if (!$user->donor->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Your donor profile has been deactivated. Please contact support.');
        }

        return $next($request);
    }
}
