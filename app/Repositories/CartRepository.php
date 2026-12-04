<?php

namespace App\Repositories;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class CartRepository
{
    public function getCartItems(int $userId): \Illuminate\Support\Collection
    {
        return Cart::where('user_id', $userId)
            ->where('is_reserved', false)
            ->with('product:id,name,price,image,stock_quantity')
            ->get();
    }

    public function addItem(int $userId, int $productId, int $quantity = 1): Cart
    {
        $product = Product::findOrFail($productId);

        if ($product->stock_quantity < $quantity) {
            throw new \Exception('Insufficient stock available.');
        }

        $cartItem = Cart::firstOrCreate(
            ['user_id' => $userId, 'product_id' => $productId],
            [
                'quantity' => 0,
                'unit_price' => $product->price,
                'line_subtotal' => 0,
            ]
        );

        $cartItem->quantity += $quantity;
        $cartItem->unit_price = $product->price;
        $cartItem->line_subtotal = round($product->price * $cartItem->quantity, 2);
        $cartItem->save();

        // Reserve stock
        $cartItem->reserveStock();

        return $cartItem;
    }

    public function updateQuantity(Cart $cartItem, int $newQuantity): Cart
    {
        $product = $cartItem->product;

        if ($product->stock_quantity < $newQuantity) {
            throw new \Exception('Insufficient stock for the requested quantity.');
        }

        $oldQuantity = $cartItem->quantity;
        $difference = $newQuantity - $oldQuantity;

        // Release old stock and reserve new quantity
        $cartItem->releaseStock();
        $cartItem->quantity = $newQuantity;
        $cartItem->line_subtotal = round($product->price * $newQuantity, 2);
        $cartItem->save();

        // Reserve new quantity
        $cartItem->reserveStock();

        return $cartItem;
    }

    public function removeItem(Cart $cartItem): void
    {
        $cartItem->releaseStock();
        $cartItem->delete();
    }

    public function clearCart(int $userId): void
    {
        Cart::where('user_id', $userId)
            ->where('is_reserved', false)
            ->get()
            ->each(fn (Cart $item) => $item->releaseStock())
            ->each(fn (Cart $item) => $item->delete());
    }

    public function getCartTotal(int $userId): float
    {
        return Cart::where('user_id', $userId)
            ->where('is_reserved', false)
            ->sum(fn (Cart $item) => $item->line_subtotal);
    }

    public function getCartCount(int $userId): int
    {
        return Cart::where('user_id', $userId)
            ->where('is_reserved', false)
            ->sum('quantity');
    }
}