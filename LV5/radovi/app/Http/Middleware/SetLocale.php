<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    // Jezik se pamti u sesiji (postavlja ga ruta /lang/{locale})
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', config('app.locale'));

        if (in_array($locale, ['hr', 'en'], true)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}