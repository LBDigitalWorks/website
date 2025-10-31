<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicy
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Build CSP directives
        $csp = [
            // Default source - only same origin
            "default-src 'self'",

            // Scripts - allow self, inline scripts (for Alpine.js, etc), and Vite
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://js.stripe.com",

            //Scripts - allow self, inline scripts for Cloudflare
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://static.cloudflareinsights.com",

            // Styles - allow self, inline styles, and Google Fonts
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",

            // Images - allow self, data URIs (for base64 images), and Stripe
            "img-src 'self' data: https: blob:",

            // Fonts - allow self and Google Fonts
            "font-src 'self' data: https://fonts.gstatic.com",

            // Connect - API calls to self and Stripe
            "connect-src 'self' https://api.stripe.com https://checkout.stripe.com",

            // Frames - allow Stripe checkout
            "frame-src 'self' https://js.stripe.com https://checkout.stripe.com https://hooks.stripe.com",

            // Form actions - allow self and Stripe
            "form-action 'self' https://checkout.stripe.com",

            // Base URI - restrict to self
            "base-uri 'self'",

            // Object - no plugins
            "object-src 'none'",

            // Upgrade insecure requests in production
            config('app.env') === 'production' ? "upgrade-insecure-requests" : "",
        ];

        // Remove empty directives and join
        $cspHeader = implode('; ', array_filter($csp));

        $response->headers->set('Content-Security-Policy', $cspHeader);

        // Additional security headers
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        return $response;
    }
}
