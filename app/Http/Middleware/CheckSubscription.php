<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckSubscription
{
    public function handle(Request $request, Closure $next, string $plan = 'starter')
    {
        $restaurant = app('restaurant');

        if (!$restaurant || !$restaurant->isSubscriptionActive()) {
            return response()->json([
                'message' => 'Obuna muddati tugagan. Iltimos, obunani yangilang.',
                'code'    => 'SUBSCRIPTION_EXPIRED',
            ], 402);
        }

        if (!$restaurant->hasPlan($plan)) {
            return response()->json([
                'message' => "Bu funksiya '{$plan}' rejasida mavjud.",
                'code'    => 'PLAN_REQUIRED',
                'required_plan' => $plan,
            ], 403);
        }

        return $next($request);
    }
}
