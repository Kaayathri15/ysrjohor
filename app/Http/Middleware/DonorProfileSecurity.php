<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class DonorProfileSecurity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Log suspicious activity
        if ($this->isSuspiciousRequest($request)) {
            Log::warning('Suspicious donor profile request detected', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'timestamp' => now(),
            ]);
        }

        // Add security headers
        $response = $next($request);
        
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        
        return $response;
    }

    /**
     * Check if the request appears suspicious
     */
    private function isSuspiciousRequest(Request $request): bool
    {
        // Check for common bot patterns
        $userAgent = $request->userAgent();
        $suspiciousPatterns = [
            'bot', 'crawler', 'spider', 'scraper', 'curl', 'wget', 'python', 'java'
        ];

        foreach ($suspiciousPatterns as $pattern) {
            if (stripos($userAgent, $pattern) !== false) {
                return true;
            }
        }

        // Check for rapid requests (basic rate limiting check)
        $key = 'donor_profile_requests_' . $request->ip();
        $requests = cache()->get($key, 0);
        
        if ($requests > 10) { // More than 10 requests in the cache period
            return true;
        }

        cache()->put($key, $requests + 1, 300); // 5 minutes

        return false;
    }
}
