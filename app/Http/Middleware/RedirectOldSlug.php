<?php

namespace App\Http\Middleware;

use App\Models\SlugRedirect;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectOldSlug
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);
        $slug = $request->segment(3);
        
        if ($slug && in_array($locale, config('app.locales'))) {
            $redirect = SlugRedirect::where('locale', $locale)
                ->where('old_slug', $slug)
                ->first();
            
            if ($redirect) {
                $newUrl = str_replace($slug, $redirect->new_slug, $request->url());
                return redirect($newUrl, $redirect->redirect_type);
            }
        }
        
        return $next($request);
    }
}
