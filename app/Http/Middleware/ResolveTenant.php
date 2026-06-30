<?php

// Bu middleware har so'rovda qaysi restoran ekanini aniqlaydi
// Subdomain yoki API header orqali ishlaydi

namespace App\Http\Middleware;

use App\Models\Restaurant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $restaurant = null;

        // 1. Subdomain orqali: oshxona.menuqr.uz
        $host = $request->getHost();
        $parts = explode('.', $host);

        if (count($parts) >= 3) {
            $subdomain = $parts[0];
            if (!in_array($subdomain, ['api', 'app', 'www'])) {
                $restaurant = Restaurant::where('slug', $subdomain)
                    ->where('is_active', true)
                    ->first();
            }
        }

        // 2. Header orqali: X-Restaurant-Slug: oshxona
        if (!$restaurant && $request->hasHeader('X-Restaurant-Slug')) {
            $restaurant = Restaurant::where('slug', $request->header('X-Restaurant-Slug'))
                ->where('is_active', true)
                ->first();
        }

        // 3. Auth user ning restoroni orqali
        if (!$restaurant && $request->user()) {
            $restaurant = $request->user()->restaurant;
        }

        if ($restaurant) {
            app()->instance('restaurant', $restaurant);
            $request->merge(['_restaurant' => $restaurant]);
        }

        return $next($request);
    }
}

