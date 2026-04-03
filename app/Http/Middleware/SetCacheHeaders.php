<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetCacheHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Skip caching for authenticated users or admin routes
        if (auth()->check() || $request->is('admin/*') || $request->is('donor/*') || $request->is('management/*')) {
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, private');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
            return $response;
        }

        // Skip caching for POST, PUT, DELETE requests
        if (!in_array($request->method(), ['GET', 'HEAD'])) {
            return $response;
        }

        // Skip caching for dynamic routes (forms, payments, etc.)
        $noCacheRoutes = [
            'donate-now',
            'contact',
            'payment/*',
            'auth/*',
            'password/*',
            'login',
            'register',
            'logout',
            'campaigns/create',
            'campaigns/*/edit',
            'admin/*',
            'donor/*',
            'management/*',
        ];

        foreach ($noCacheRoutes as $route) {
            if ($request->is($route)) {
                $response->headers->set('Cache-Control', 'no-cache, must-revalidate, max-age=0');
                $response->headers->set('Pragma', 'no-cache');
                $response->headers->set('Expires', '0');
                return $response;
            }
        }

        // Set cache headers based on content type
        $contentType = $response->headers->get('Content-Type', '');

        if (str_contains($contentType, 'text/html')) {
            // HTML pages - cache for 1 hour, allow revalidation
            // Use shorter cache for HTML to allow content updates
            $response->headers->set('Cache-Control', 'public, max-age=3600, must-revalidate');
            $response->headers->set('Expires', gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');
            
            // Add Last-Modified header for better caching
            $response->headers->set('Last-Modified', gmdate('D, d M Y H:i:s') . ' GMT');
            
            // Add ETag based on request URI and query string (stable hash)
            $etag = md5($request->getRequestUri() . ($request->getQueryString() ?? ''));
            $response->headers->set('ETag', '"' . $etag . '"');
            
            // Handle If-None-Match header for 304 Not Modified responses
            $ifNoneMatch = $request->header('If-None-Match');
            if ($ifNoneMatch && str_contains($ifNoneMatch, $etag)) {
                return response('', 304)->withHeaders([
                    'ETag' => '"' . $etag . '"',
                    'Cache-Control' => 'public, max-age=3600, must-revalidate',
                    'Last-Modified' => gmdate('D, d M Y H:i:s') . ' GMT',
                ]);
            }
        } elseif (str_contains($contentType, 'application/json')) {
            // API responses - cache for 5 minutes
            $response->headers->set('Cache-Control', 'public, max-age=300, must-revalidate');
        } elseif (str_contains($contentType, 'text/css') || str_contains($contentType, 'application/javascript')) {
            // CSS and JS - cache for 1 year (with versioning)
            $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');
            $response->headers->set('Expires', gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
        } elseif (str_contains($contentType, 'image/')) {
            // Images - cache for 1 year
            $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');
            $response->headers->set('Expires', gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
        } elseif (str_contains($contentType, 'font/') || str_contains($contentType, 'application/font')) {
            // Fonts - cache for 1 year
            $response->headers->set('Cache-Control', 'public, max-age=31536000, immutable');
            $response->headers->set('Expires', gmdate('D, d M Y H:i:s', time() + 31536000) . ' GMT');
        } elseif (str_contains($contentType, 'application/pdf')) {
            // PDFs - cache for 1 week
            $response->headers->set('Cache-Control', 'public, max-age=604800');
            $response->headers->set('Expires', gmdate('D, d M Y H:i:s', time() + 604800) . ' GMT');
        }

        return $response;
    }
}

