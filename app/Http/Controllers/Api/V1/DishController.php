<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DishController extends Controller
{
    private function restaurant() { return app('restaurant'); }

    // GET /api/v1/dishes
    public function index(Request $request)
    {
        $query = $this->restaurant()->dishes()->with('category');

        if ($request->category_id) $query->where('category_id', $request->category_id);
        if ($request->is_available !== null) $query->where('is_available', $request->boolean('is_available'));
        if ($request->search) $query->whereRaw("JSON_SEARCH(name, 'one', ?) IS NOT NULL", ["%{$request->search}%"]);

        return response()->json(
            $query->orderBy('order')->paginate($request->get('per_page', 20))
        );
    }

    // GET /api/v1/dishes/{id}
    public function show(Dish $dish)
    {
        $this->authorizeDish($dish);
        return response()->json($dish->load('category'));
    }

    // POST /api/v1/dishes
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|array',
            'name.uz'        => 'required|string|max:200',
            'name.ru'        => 'nullable|string|max:200',
            'name.en'        => 'nullable|string|max:200',
            'description'    => 'nullable|array',
            'description.uz' => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'old_price'      => 'nullable|numeric|min:0',
            'photo'          => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'calories'       => 'nullable|integer',
            'weight'         => 'nullable|integer',
            'cooking_time'   => 'nullable|integer',
            'labels'         => 'nullable|array',
            'is_available'   => 'boolean',
            'is_featured'    => 'boolean',
        ]);

        $data['restaurant_id'] = $this->restaurant()->id;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store("restaurants/{$this->restaurant()->id}/dishes", 'public');
        }

        $dish = Dish::create($data);

        return response()->json($dish->load('category'), 201);
    }

    // PUT /api/v1/dishes/{id}
    public function update(Request $request, Dish $dish)
    {
        $this->authorizeDish($dish);

        $data = $request->validate([
            'category_id'  => 'sometimes|exists:categories,id',
            'name'         => 'sometimes|array',
            'name.uz'      => 'required_with:name|string|max:200',
            'description'  => 'nullable|array',
            'price'        => 'sometimes|numeric|min:0',
            'old_price'    => 'nullable|numeric|min:0',
            'photo'        => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'calories'     => 'nullable|integer',
            'weight'       => 'nullable|integer',
            'cooking_time' => 'nullable|integer',
            'labels'       => 'nullable|array',
            'is_available' => 'boolean',
            'is_featured'  => 'boolean',
            'order'        => 'nullable|integer',
        ]);

        if ($request->hasFile('photo')) {
            if ($dish->photo) Storage::disk('public')->delete($dish->photo);
            $data['photo'] = $request->file('photo')
                ->store("restaurants/{$this->restaurant()->id}/dishes", 'public');
        }

        $dish->update($data);

        return response()->json($dish->fresh()->load('category'));
    }

    // DELETE /api/v1/dishes/{id}
    public function destroy(Dish $dish)
    {
        $this->authorizeDish($dish);
        if ($dish->photo) Storage::disk('public')->delete($dish->photo);
        $dish->delete();
        return response()->json(['message' => 'Taom o\'chirildi.']);
    }

    // PATCH /api/v1/dishes/{id}/toggle — mavjud/mavjud emas
    public function toggle(Dish $dish)
    {
        $this->authorizeDish($dish);
        $dish->update(['is_available' => !$dish->is_available]);
        return response()->json(['is_available' => $dish->is_available]);
    }

    private function authorizeDish(Dish $dish): void
    {
        abort_if($dish->restaurant_id !== $this->restaurant()->id, 403, 'Ruxsat yo\'q.');
    }
}
