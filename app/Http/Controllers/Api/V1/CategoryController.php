<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    private function restaurant() { return app('restaurant'); }

    // GET /api/v1/categories
    public function index(Request $request)
    {
        $categories = $this->restaurant()
            ->categories()
            ->with(['dishes' => fn($q) => $q->where('is_available', true)->orderBy('order')])
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        return response()->json($categories);
    }

    // POST /api/v1/categories
    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_id'    => 'required|exists:menus,id',
            'name'       => 'required|array',
            'name.uz'    => 'required|string|max:100',
            'name.ru'    => 'nullable|string|max:100',
            'name.en'    => 'nullable|string|max:100',
            'icon'       => 'nullable|string|max:10',
            'image'      => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'order'      => 'nullable|integer',
            'is_active'  => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store("restaurants/{$this->restaurant()->id}/categories", 'public');
        }

        $category = $this->restaurant()->categories()->create($data);

        return response()->json($category, 201);
    }

    // PUT /api/v1/categories/{id}
    public function update(Request $request, Category $category)
    {
        $this->authorizeCategory($category);

        $data = $request->validate([
            'name'      => 'sometimes|array',
            'name.uz'   => 'required_with:name|string|max:100',
            'icon'      => 'nullable|string|max:10',
            'image'     => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'order'     => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($category->image) Storage::disk('public')->delete($category->image);
            $data['image'] = $request->file('image')
                ->store("restaurants/{$this->restaurant()->id}/categories", 'public');
        }

        $category->update($data);

        return response()->json($category);
    }

    // DELETE /api/v1/categories/{id}
    public function destroy(Category $category)
    {
        $this->authorizeCategory($category);
        if ($category->image) Storage::disk('public')->delete($category->image);
        $category->delete();
        return response()->json(['message' => 'Kategoriya o\'chirildi.']);
    }

    // PUT /api/v1/categories/reorder — drag & drop tartib
    public function reorder(Request $request)
    {
        $request->validate(['items' => 'required|array', 'items.*.id' => 'required|integer', 'items.*.order' => 'required|integer']);

        foreach ($request->items as $item) {
            Category::where('id', $item['id'])
                ->where('restaurant_id', $this->restaurant()->id)
                ->update(['order' => $item['order']]);
        }

        return response()->json(['message' => 'Tartib saqlandi.']);
    }

    private function authorizeCategory(Category $category): void
    {
        abort_if($category->restaurant_id !== $this->restaurant()->id, 403, 'Ruxsat yo\'q.');
    }
}
