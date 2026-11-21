<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        $products = Product::where('is_active', true)
            ->with('category:id,name')
            ->latest()
            ->paginate(24, ['id', 'name', 'price', 'image', 'description', 'category_id'])
            ->through(function (Product $product): array {
                return $this->present($product);
            });

        return Inertia::render('products/index', [
            'products' => $products,
            'default_no_image' => asset('images/no_images.jpeg'),
        ]);
    }

    public function show(Product $product): Response
    {
        abort_unless($product->is_active && ! $product->trashed(), 404);

        return Inertia::render('products/show', [
            'product' => $this->present($product->load('category:id,name')),
            'default_no_image' => asset('images/no_images.jpeg'),
        ]);
    }

    /** @return array<string, mixed> */
    private function present(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'description' => $product->description_text,
            'image' => $product->image_url,
            'category' => $product->category?->name,
            'stock_quantity' => $product->stock_quantity,
        ];
    }
}
