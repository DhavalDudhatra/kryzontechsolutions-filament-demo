<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Category;
use App\Models\ContentPage;
use App\Models\Faq;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\OrderService;
use App\Support\SettingsStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class StorefrontController extends Controller
{
    public function contact(): Response
    {
        return Inertia::render('contact', [
            'contact' => [
                'email' => SettingsStore::get('contact_email'),
                'phone' => SettingsStore::get('contact_phone'),
                'address' => SettingsStore::get('company_address'),
            ],
        ]);
    }

    public function faqs(): Response
    {
        $faqs = Faq::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('category')
            ->get(['category', 'question', 'answer']);

        return Inertia::render('faqs', [
            'faqs' => $faqs,
        ]);
    }

    public function support(): Response
    {
        return Inertia::render('support');
    }

    public function about(): Response
    {
        return Inertia::render('about', [
            'content' => $this->contentPage('about'),
        ]);
    }

    public function privacyPolicy(): Response
    {
        return $this->legalPage('privacy-policy');
    }

    public function terms(): Response
    {
        return $this->legalPage('terms-and-conditions');
    }

    public function returnPolicy(): Response
    {
        return $this->legalPage('return-policy');
    }

    public function shippingPolicy(): Response
    {
        return $this->legalPage('shipping-policy');
    }

    public function cancellationPolicy(): Response
    {
        return $this->legalPage('cancellation-policy');
    }

    public function paymentInformation(): Response
    {
        return $this->legalPage('payment-information');
    }

    public function cookiePolicy(): Response
    {
        return $this->legalPage('cookie-policy');
    }

    private function legalPage(string $slug): Response
    {
        return Inertia::render('legal', [
            'page' => $this->contentPage($slug),
        ]);
    }

    /**
     * @return array{title: string, description: string, updated_at: string, sections: array<int, array{heading: string, paragraphs: array<int, string>}>}
     */
    private function contentPage(string $slug): array
    {
        $page = ContentPage::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        // Provide fallback content if page doesn't exist instead of 404
        if (! $page) {
            return [
                'title' => ucfirst($slug),
                'description' => "Page not found: {$slug}",
                'updated_at' => '',
                'sections' => [],
            ];
        }

        return [
            'title' => $page->title,
            'description' => (string) $page->description,
            'updated_at' => $page->updated_at?->format('F Y') ?? '',
            'sections' => $page->sections ?? [],
        ];
    }

    public function checkout(Request $request): Response|RedirectResponse
    {
        $requestedItems = json_decode((string) $request->query('cart'), true);
        $requestedItems = is_array($requestedItems) ? $requestedItems : [[
            'product_id' => $request->integer('product'),
            'quantity' => 1,
        ]];
        $quantities = collect($requestedItems)
            ->filter(fn ($item): bool => is_array($item) && (int) ($item['product_id'] ?? 0) > 0)
            ->mapWithKeys(fn (array $item): array => [
                (int) $item['product_id'] => min(100, max(1, (int) ($item['quantity'] ?? 1))),
            ]);

        if ($quantities->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty. Add a product before checking out.');
        }

        $products = Product::query()
            ->where('is_active', true)
            ->whereIn('id', $quantities->keys())
            ->get();

        if ($products->isEmpty() || $products->count() !== $quantities->count()) {
            return redirect()->route('cart')->with('error', 'One or more items are no longer available. Please review your cart.');
        }

        if ($products->contains(fn (Product $product): bool => $quantities[$product->id] > $product->stock_quantity)) {
            return redirect()->route('cart')->with('error', 'One or more items no longer have enough stock. Please reduce the quantity.');
        }

        $checkoutToken = Str::random(64);
        $request->session()->put('checkout_token', $checkoutToken);
        $user = $request->user();

        return Inertia::render('checkout', [
            'checkout_token' => $checkoutToken,
            'customer' => [
                'name' => $user?->name,
                'email' => $user?->email,
            ],
            'addresses' => $user
                ? $user->addresses()->orderByDesc('is_default')->latest()->get()->map(fn ($address): array => [
                    'id' => $address->id,
                    'label' => $address->label,
                    'full_name' => $address->full_name,
                    'phone' => $address->phone,
                    'address_line1' => $address->address_line1,
                    'address_line2' => $address->address_line2,
                    'city' => $address->city,
                    'state' => $address->state,
                    'postal_code' => $address->postal_code,
                    'country' => $address->country,
                    'is_default' => (bool) $address->is_default,
                ])->values()
                : [],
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

    public function validateCart(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'items' => ['required', 'array', 'max:50'],
                'items.*.product_id' => ['required', 'integer', 'min:1'],
                'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
            ]);
        } catch (\ValidationException $e) {
            // Format validation errors in a user-friendly way
            $errors = $e->errors();
            $firstError = head($errors) ?? 'Validation failed';

            return response()->json([
                'error' => is_array($firstError) ? $firstError[0] : $firstError,
                'details' => $errors,
            ], $e->status);
        }

        $requested = collect($data['items']);
        $products = Product::whereNotTrashed()
            ->whereIn('id', $requested->pluck('product_id')->unique()->all())
            ->get()
            ->keyBy('id');

        $items = [];
        $removed = [];

        foreach ($requested as $item) {
            $product = $products->get((int) $item['product_id']);
            $stock = $product ? max(0, (int) $product->stock_quantity) : 0;

            if (! $product || $product->trashed() || ! $product->is_active || $stock < 1) {
                $removed[] = (int) $item['product_id'];

                continue;
            }

            $quantity = min((int) $item['quantity'], $stock);

            $items[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image_url,
                'stock_quantity' => $stock,
                'quantity' => $quantity,
                'adjusted' => $quantity !== (int) $item['quantity'],
            ];
        }

        return response()->json([
            'items' => $items,
            'removed' => array_values(array_unique($removed)),
        ]);
    }

    public function categories(): Response
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('name')
            ->get(['id', 'name', 'description', 'image'])
            ->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
                'image' => $category->image_url,
                'products_count' => (int) $category->products_count,
            ])
            ->filter(fn (array $category): bool => $category['products_count'] > 0)
            ->values();

        return Inertia::render('categories/index', [
            'categories' => $categories,
            'default_no_image' => asset('images/no_images.jpeg'),
        ]);
    }

    public function storeOrder(StoreOrderRequest $request, OrderService $orderService): RedirectResponse
    {
        $data = $request->validated();
        $sessionToken = (string) $request->session()->get('checkout_token');

        abort_unless(
            $sessionToken !== '' && hash_equals($sessionToken, $data['checkout_token']),
            409,
            'This checkout session has expired.'
        );

        unset($data['checkout_token']);

        $subtotal = OrderService::previewSubtotal($data['items']);
        $freeThreshold = (float) (SettingsStore::get('free_shipping_threshold', '500') ?? 500);
        $shippingFee = (float) (SettingsStore::get('shipping_fee', '49') ?? 49);
        $data['shipping_amount'] = $subtotal >= $freeThreshold ? 0 : $shippingFee;

        $order = $orderService->create($data, $request->user());

        $request->session()->forget('checkout_token');
        $request->session()->put('recent_order_id', $order->id);

        return redirect()->route('orders.confirmation');
    }

    public function confirmation(Request $request): Response|RedirectResponse
    {
        $order = Order::query()
            ->with('items')
            ->find($request->session()->get('recent_order_id'));

        if (! $order) {
            return redirect()->route('home')->with('error', 'No recent order was found. Please open your order history instead.');
        }

        return Inertia::render('order-confirmation', [
            'order' => [
                'order_number' => $order->order_number,
                'customer_email' => $order->customer_email,
                'shipping_address' => $order->shipping_address,
                'total_amount' => (float) $order->total_amount,
                'status_label' => $order->status->getLabel(),
                'items' => $order->items->map(fn (OrderItem $item): array => [
                    'id' => $item->id,
                    'product_name' => $item->product_name,
                    'quantity' => $item->quantity,
                    'line_subtotal' => (float) $item->line_subtotal,
                ])->values(),
            ],
        ]);
    }
}
