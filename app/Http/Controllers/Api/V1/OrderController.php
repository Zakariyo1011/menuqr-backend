<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Events\OrderCreated;
use App\Events\OrderStatusUpdated;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private function restaurant() { return app('restaurant'); }

    // GET /api/v1/orders — admin uchun
    public function index(Request $request)
    {
        $query = $this->restaurant()->orders()->with(['table', 'items.dish']);

        if ($request->status) $query->where('status', $request->status);
        if ($request->date)   $query->whereDate('created_at', $request->date);

        return response()->json(
            $query->latest()->paginate($request->get('per_page', 30))
        );
    }

    // POST /api/v1/orders — mijoz buyurtma beradi (auth shart emas)
    public function store(Request $request)
    {
        $data = $request->validate([
            'qr_token' => 'required|exists:tables,qr_token',
            'items'    => 'required|array|min:1',
            'items.*.dish_id'  => 'required|exists:dishes,id',
            'items.*.quantity' => 'required|integer|min:1|max:99',
            'items.*.note'     => 'nullable|string|max:200',
            'note'     => 'nullable|string|max:500',
        ]);

        $table = RestaurantTable::where('qr_token', $data['qr_token'])->firstOrFail();
        $restaurant = $table->restaurant;

        // Taomlarni tekshirish va narxlarni olish
        $items = [];
        $subtotal = 0;

        foreach ($data['items'] as $item) {
            $dish = Dish::find($item['dish_id']);

            if ($dish->restaurant_id !== $restaurant->id) {
                return response()->json(['message' => 'Noto\'g\'ri taom.'], 422);
            }

            if (!$dish->is_available) {
                return response()->json([
                    'message' => "'{$dish->translate('name')}' hozirda mavjud emas."
                ], 422);
            }

            $total = $dish->price * $item['quantity'];
            $subtotal += $total;

            $items[] = [
                'dish_id'    => $dish->id,
                'dish_name'  => $dish->name,   // JSON snapshot
                'dish_price' => $dish->price,
                'quantity'   => $item['quantity'],
                'total'      => $total,
                'note'       => $item['note'] ?? null,
            ];
        }

        // Order yaratish
        $order = Order::create([
            'restaurant_id' => $restaurant->id,
            'table_id'      => $table->id,
            'order_number'  => Order::nextNumber($restaurant->id),
            'subtotal'      => $subtotal,
            'total'         => $subtotal,
            'note'          => $data['note'] ?? null,
        ]);

        $order->items()->createMany($items);

        // WebSocket — oshpaz panelini xabardor qilish
        broadcast(new OrderCreated($order->load(['table', 'items'])))->toOthers();

        return response()->json([
            'message'      => 'Buyurtmangiz qabul qilindi!',
            'order_number' => $order->order_number,
            'order'        => $order->load('items'),
        ], 201);
    }

    // PATCH /api/v1/orders/{id}/status — admin/chef status o'zgartiradi
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:confirmed,preparing,ready,served,completed,cancelled',
        ]);

        $order->update(['status' => $data['status']]);

        // WebSocket — mijoz va boshqa ekranlarni xabardor qilish
        broadcast(new OrderStatusUpdated($order))->toOthers();

        return response()->json($order->fresh()->load(['table', 'items']));
    }

    // GET /api/v1/orders/live — oshpaz paneli uchun live buyurtmalar
    public function live()
    {
        $orders = $this->restaurant()
            ->orders()
            ->with(['table', 'items.dish'])
            ->whereIn('status', ['new', 'confirmed', 'preparing', 'ready'])
            ->latest()
            ->get();

        return response()->json($orders);
    }

    // GET /api/v1/orders/stats — analitika uchun
    public function stats(Request $request)
    {
        $restaurant = $this->restaurant();
        $date = $request->get('date', today()->toDateString());

        $today = $restaurant->orders()->whereDate('created_at', $date);

        return response()->json([
            'total_orders'   => $today->count(),
            'total_revenue'  => $today->where('status', 'completed')->sum('total'),
            'avg_check'      => $today->where('status', 'completed')->avg('total'),
            'by_status'      => $today->selectRaw('status, count(*) as count')->groupBy('status')->pluck('count', 'status'),
            'popular_dishes' => $restaurant->orders()
                ->whereDate('orders.created_at', $date)
                ->join('order_items', 'orders.id', '=', 'order_items.order_id')
                ->selectRaw('order_items.dish_name, sum(order_items.quantity) as total_qty')
                ->groupBy('order_items.dish_name')
                ->orderByDesc('total_qty')
                ->limit(5)
                ->get(),
        ]);
    }
}
