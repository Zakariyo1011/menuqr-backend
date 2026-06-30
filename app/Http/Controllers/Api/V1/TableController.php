<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class TableController extends Controller
{
    private function restaurant() { return app('restaurant'); }

    // GET /api/v1/tables
    public function index()
    {
        return response()->json(
            $this->restaurant()->tables()->where('is_active', true)->get()
        );
    }

    // POST /api/v1/tables
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:50',
            'capacity' => 'nullable|integer|min:1|max:50',
            'zone'     => 'nullable|string|max:50',
        ]);

        $table = $this->restaurant()->tables()->create($data);

        // QR kod rasmini generate qilish
        $qrUrl = config('app.frontend_url') . '/menu/' . $table->qr_token;
        $qrPath = "restaurants/{$this->restaurant()->id}/qr/{$table->qr_token}.svg";

        $qrCode = QrCode::format('svg')
            ->size(300)
            ->margin(2)
            ->generate($qrUrl);

        Storage::disk('public')->put($qrPath, $qrCode);

        return response()->json([
            'table'  => $table,
            'qr_url' => $qrUrl,
            'qr_image' => asset('storage/' . $qrPath),
        ], 201);
    }

    // DELETE /api/v1/tables/{id}
    public function destroy(RestaurantTable $table)
    {
        abort_if($table->restaurant_id !== $this->restaurant()->id, 403);
        $table->update(['is_active' => false]);
        return response()->json(['message' => 'Stol o\'chirildi.']);
    }

    // GET /api/v1/menu/{qr_token} — mijoz QR skanerlaganda
    public function publicMenu(string $qrToken)
    {
        $table = RestaurantTable::where('qr_token', $qrToken)
            ->where('is_active', true)
            ->with('restaurant')
            ->firstOrFail();

        $restaurant = $table->restaurant;

        $categories = $restaurant->categories()
            ->with(['dishes' => fn($q) => $q->where('is_available', true)->orderBy('order')])
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        return response()->json([
            'restaurant' => [
                'name'     => $restaurant->name,
                'logo'     => $restaurant->logo_url,
                'currency' => $restaurant->currency,
                'languages'=> $restaurant->languages,
            ],
            'table'      => $table->only(['id', 'name']),
            'categories' => $categories,
        ]);
    }
}
