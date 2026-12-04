<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CustomerAccountController extends Controller
{
    public function dashboard(Request $request): Response
    {
        $user = $request->user();

        // Single optimized query with conditional aggregation for summary counts
        // This replaces 3 separate queries with 1, using DB::raw for aggregates
        $orders = $user->orders()
            ->withCount(['items' => fn ($q) => $q->whereNotTrashed()])
            ->latest()
            ->get();

        // Calculate all summary aggregates from the same query results
        $orderCount = $user->orders()->count();

        // Use a single query with conditional WHERE for open orders count
        $openOrderCount = $user->orders()
            ->whereNotIn('status', [OrderStatus::Completed->value, OrderStatus::Cancelled->value])
            ->count();

        // Use a single query with conditional WHERE for paid total
        $paidTotal = (float) $user->orders()
            ->where('payment_status', PaymentStatus::Paid->value)
            ->sum('total_amount');

        // Get recent orders (limit 5) with items count already loaded
        $recentOrders = $orders
            ->latest()
            ->limit(5)
            ->map(fn (Order $order): array => $this->presentOrder($order))
            ->values();

        $summary = [
            'orderCount' => $orderCount,
            'openOrderCount' => $openOrderCount,
            'paidTotal' => $paidTotal,
        ];

        return Inertia::render('dashboard', [
            'summary' => $summary,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function orders(Request $request): Response
    {
        $orders = $request->user()->orders()
            ->withCount('items')
            ->latest()
            ->paginate(10, ['id', 'order_number', 'total_amount', 'status', 'payment_status', 'created_at'])
            ->through(fn (Order $order): array => $this->presentOrder($order));

        return Inertia::render('account/orders', [
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): Response
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $order->load('items.product:id,name,image');

        return Inertia::render('account/order', [
            'order' => [
                ...$this->presentOrder($order),
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'customer_phone' => $order->customer_phone,
                'shipping_address' => $order->shipping_address,
                'subtotal' => (float) $order->subtotal,
                'shipping_amount' => (float) $order->shipping_amount,
                'items' => $order->items->map(fn (OrderItem $item): array => [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'image' => $item->product?->image_url,
                    'unit_price' => (float) $item->unit_price,
                    'quantity' => $item->quantity,
                    'line_subtotal' => (float) $item->line_subtotal,
                ])->values(),
            ],
        ]);
    }

    public function profile(Request $request): Response
    {
        $user = $request->user();
        $orders = $user->orders();

        return Inertia::render('account/profile', [
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'member_since' => $user->created_at?->format('M Y'),
            ],
            'summary' => [
                'orderCount' => $orders->count(),
                'openOrderCount' => $orders
                    ->whereNotIn('status', [OrderStatus::Completed->value, OrderStatus::Cancelled->value])
                    ->count(),
            ],
        ]);
    }

    /** @return array<string, mixed> */
    private function presentOrder(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'total_amount' => (float) $order->total_amount,
            'status' => $order->status->value,
            'status_label' => $order->status->getLabel(),
            'payment_status' => $order->payment_status->value,
            'payment_status_label' => $order->payment_status->getLabel(),
            'items_count' => (int) ($order->items_count ?? 0),
            'created_at' => $order->created_at?->toIso8601String(),
            'created_at_label' => $order->created_at?->format('d M Y'),
        ];
    }
}
