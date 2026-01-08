<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get locale from URL parameter or session, default to 'en'
        $locale = $request->segment(1);
        
        // Check if the locale is valid
        if (!in_array($locale, ['en', 'fr'])) {
            $locale = session('locale', 'en');
        }
        
       // Set application locale
        app()->setLocale($locale);
        
        // Store locale in session
        session(['locale' => $locale]);

        return $next($request);
    }
}
