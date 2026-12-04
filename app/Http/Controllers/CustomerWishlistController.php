<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CustomerWishlistController extends Controller
{
    public function index(Request $request): Response
    {
        $items = WishlistItem::query()
            ->where('user_id', $request->user()->id)
            ->with('product:id,name,price,image,description,category_id,stock_quantity', 'product.category:id,name')
            ->whereHas('product', fn ($q) => $q->where('is_active', true)->whereNotTrashed())
            ->latest()
            ->get()
            ->map(fn (WishlistItem $item): ?array => $item->product ? [
                'id' => $item->product->id,
                'name' => $item->product->name,
                'price' => $item->product->price,
                'image' => $item->product->image_url,
                'description' => $item->product->description_text,
                'category' => $item->product->category?->name,
                'stock_quantity' => $item->product->stock_quantity,
                'wishlist_item_id' => $item->id,
            ] : null)
            ->filter()
            ->values();

        return Inertia::render('account/wishlist', [
            'items' => $items,
            'default_no_image' => asset('images/no_images.jpeg'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $request->validate([
                'product_id' => ['required', 'integer', 'exists:products,id'],
            ]);

            WishlistItem::firstOrCreate([
                'user_id' => $request->user()->id,
                'product_id' => $data['product_id'],
            ]);

            return redirect()->back();
        } catch (\ValidationException $e) {
            return redirect()->back()->withErrors($e->message());
        }
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        WishlistItem::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->delete();

        return redirect()->back();
    }
}
