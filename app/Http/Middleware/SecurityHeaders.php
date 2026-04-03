<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Add security headers
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
        
        // Content Security Policy
        $csp = "default-src 'self'; " .
               // Allow reCAPTCHA and existing CDNs
               "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://www.google.com https://www.gstatic.com https://www.recaptcha.net https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; " .
               // Allow Google Fonts styles
               "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; " .
               // Allow font files (including data: embedded fonts)
               "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:; " .
               // Images (include gstatic)
               "img-src 'self' data: https: https://www.gstatic.com; " .
               // XHR/fetch endpoints (allow reCAPTCHA network calls)
               "connect-src 'self' https://www.google.com https://www.gstatic.com https://www.recaptcha.net; " .
               // Allow embedding Google reCAPTCHA iframe
               "frame-src 'self' https://www.google.com https://www.gstatic.com https://www.recaptcha.net; " .
               // Allow this app to be framed by self and Google reCAPTCHA contexts
               "frame-ancestors 'self' https://www.google.com https://www.recaptcha.net https://www.gstatic.com;";
        
        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
