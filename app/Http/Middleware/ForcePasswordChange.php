<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && 
            $request->user()->needs_password_change && 
            !$request->routeIs('change-password') && 
            !$request->routeIs('change-password.update') &&
            !$request->routeIs('logout')) {
            
            return redirect()->route('change-password')
                ->with('warning', 'You must change your password before proceeding.');
        }

        return $next($request);
    }
}
