<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\RestaurantUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // POST /api/v1/auth/register — Yangi restoran + owner yaratish
    public function register(Request $request)
    {
        $data = $request->validate([
            'restaurant_name' => 'required|string|max:255',
            'slug'            => 'required|string|unique:restaurants,slug|alpha_dash|max:50',
            'name'            => 'required|string|max:255',
            'phone'           => 'required|string|max:20',
            'password'        => 'required|string|min:8|confirmed',
        ]);

        // Restoran yaratish
        $restaurant = Restaurant::create([
            'name'         => $data['restaurant_name'],
            'slug'         => $data['slug'],
            'plan'         => 'starter',
            'trial_ends_at' => now()->addDays(14), // 14 kun bepul sinov
        ]);

        // Default menyu yaratish
        $menu = $restaurant->menus()->create([
            'name'       => ['uz' => 'Asosiy menyu', 'ru' => 'Основное меню', 'en' => 'Main menu'],
            'is_default' => true,
        ]);

        // Owner yaratish
        $user = $restaurant->users()->create([
            'name'     => $data['name'],
            'phone'    => $data['phone'],
            'password' => Hash::make($data['password']),
            'role'     => 'owner',
        ]);

        $token = $user->createToken('menuqr')->plainTextToken;

        return response()->json([
            'message'    => "Restoran yaratildi! 14 kunlik sinov davri boshlandi.",
            'token'      => $token,
            'user'       => $user,
            'restaurant' => $restaurant,
        ], 201);
    }

    // POST /api/v1/auth/login
    public function login(Request $request)
    {
        $data = $request->validate([
            'phone'    => 'required|string',
            'password' => 'required|string',
            'slug'     => 'required|string', // qaysi restoran
        ]);

        $restaurant = Restaurant::where('slug', $data['slug'])->firstOrFail();

        $user = $restaurant->users()
            ->where('phone', $data['phone'])
            ->where('is_active', true)
            ->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'phone' => ['Telefon yoki parol noto\'g\'ri.'],
            ]);
        }

        $user->update(['last_login_at' => now()]);
        $token = $user->createToken('menuqr')->plainTextToken;

        return response()->json([
            'token'      => $token,
            'user'       => $user,
            'restaurant' => $restaurant,
        ]);
    }

    // POST /api/v1/auth/logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Chiqildi.']);
    }

    // GET /api/v1/auth/me
    public function me(Request $request)
    {
        return response()->json([
            'user'       => $request->user()->load('restaurant'),
            'restaurant' => $request->user()->restaurant,
        ]);
    }
}
