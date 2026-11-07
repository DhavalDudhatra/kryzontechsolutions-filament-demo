<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\OrderService;
use App\Support\SettingsStore;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class StorefrontController extends Controller
{
    public function contact(): Response
    {
        $settings = SettingsStore::all();

        return Inertia::render('contact', [
            'contact' => [
                'email' => $settings['contact_email'] ?: 'support@example.com',
                'phone' => $settings['contact_phone'] ?: '+91 00000 00000',
                'address' => $settings['company_address'] ?: 'Mon–Sat, 9:00 AM–6:00 PM',
            ],
        ]);
    }

    public function faqs(): Response
    {
        return Inertia::render('faqs');
    }

    public function support(): Response
    {
        return Inertia::render('support');
    }

    public function checkout(Request $request): Response
    {
        $requestedItems = json_decode((string) $request->query('cart'), true);
        $requestedItems = is_array($requestedItems) ? $requestedItems : [[
            'product_id' => $request->integer('product'),
            'quantity' => 1,
        ]];
        $quantities = collect($requestedItems)->mapWithKeys(fn (array $item): array => [(int) ($item['product_id'] ?? 0) => max(1, (int) ($item['quantity'] ?? 1))]);
        $products = Product::query()->where('is_active', true)->whereIn('id', $quantities->keys())->get();

        abort_if($products->isEmpty() || $products->count() !== $quantities->count(), 404);

        $checkoutToken = Str::random(64);
        $request->session()->put('checkout_token', $checkoutToken);

        return Inertia::render('checkout', [
            'checkout_token' => $checkoutToken,
            'products' => $products->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image_url,
                'stock_quantity' => $product->stock_quantity,
                'quantity' => $quantities[$product->id],
            ])->values(),
        ]);
    }

    public function cart(): Response
    {
        return Inertia::render('cart');
    }

    public function storeOrder(Request $request, OrderService $orderService): Response
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:2000'],
            'checkout_token' => ['required', 'string', 'size:64'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        abort_unless(hash_equals((string) $request->session()->pull('checkout_token'), $data['checkout_token']), 409, 'This checkout session has expired.');
        unset($data['checkout_token']);

        $order = $orderService->create([
            ...$data,
        ]);

        return Inertia::render('order-confirmation', [
            'order' => $order->load('items'),
        ]);
    }
}
