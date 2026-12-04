<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $products = Product::query()
            ->where('is_active', true)
            ->with('category:id,name')
            ->latest()
            ->limit(8)
            ->get(['id', 'name', 'price', 'image', 'description', 'category_id', 'stock_quantity'])
            ->map(fn (Product $product): array => $this->presentProduct($product))
            ->values();

        $techProducts = Product::query()
            ->where('is_active', true)
            ->whereHas('category', fn ($query) => $query->where('name', 'Technology'))
            ->with('category:id,name')
            ->latest()
            ->limit(2)
            ->get(['id', 'name', 'price', 'image', 'description', 'category_id', 'stock_quantity'])
            ->map(fn (Product $product): array => $this->presentProduct($product))
            ->values();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('name')
            ->get(['id', 'name', 'image'])
            ->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'image' => $category->image_url,
                'products_count' => (int) $category->products_count,
            ])
            ->filter(fn (array $category): bool => $category['products_count'] > 0)
            ->values();

        return Inertia::render('home', [
            'products' => $products,
            'techProducts' => $techProducts,
            'categories' => $categories,
            'default_no_image' => asset('images/no_images.jpeg'),
        ]);
    }

    /** @return array<string, mixed> */
    private function presentProduct(Product $product): array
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
