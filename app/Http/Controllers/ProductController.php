<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        try {
            $hasBrandColumn = Schema::hasColumn('products', 'brand_id');
            $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'sort' => ['nullable', 'in:newest,price_low,price_high,name'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'gte:min_price'],
            'brand' => ['nullable', 'string', 'max:100'],
        ]);

        $products = Product::query()
            ->where('is_active', true)
            ->with($hasBrandColumn ? ['category:id,name', 'brand:id,name'] : ['category:id,name'])
            ->when(filled($filters['search'] ?? null), function (Builder $query) use ($filters): void {
                $search = '%'.$filters['search'].'%';

                $query->where(fn (Builder $query) => $query
                    ->where('name', 'like', $search)
                    ->orWhere('description', 'like', $search));
            })
            ->when(filled($filters['category'] ?? null), fn (Builder $query) => $query->where('category_id', $filters['category']))
            ->when(isset($filters['min_price']), fn (Builder $query) => $query->where('price', '>=', $filters['min_price']))
            ->when(isset($filters['max_price']), fn (Builder $query) => $query->where('price', '<=', $filters['max_price']))
            ->when($hasBrandColumn && filled($filters['brand'] ?? null), fn (Builder $query) => $query->whereHas('brand', fn (Builder $brandQuery) => $brandQuery->where('name', $filters['brand'])))
            ->when(($filters['sort'] ?? null) === 'price_low', fn (Builder $query) => $query->orderBy('price')->orderBy('name'))
            ->when(($filters['sort'] ?? null) === 'price_high', fn (Builder $query) => $query->orderByDesc('price')->orderBy('name'))
            ->when(($filters['sort'] ?? null) === 'name', fn (Builder $query) => $query->orderBy('name'))
            ->when(! isset($filters['sort']) || $filters['sort'] === 'newest', fn (Builder $query) => $query->latest())
            ->paginate(12, ['id', 'name', 'price', 'image', 'description', 'category_id', 'stock_quantity'])
            ->withQueryString()
            ->through(fn (Product $product): array => $this->present($product));

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn (Builder $query) => $query->where('is_active', true)])
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'products_count' => (int) $category->products_count,
            ])
            ->filter(fn (array $category): bool => $category['products_count'] > 0)
            ->values();

        return Inertia::render('products/index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $filters['search'] ?? null,
                'category' => isset($filters['category']) ? (int) $filters['category'] : null,
                'sort' => $filters['sort'] ?? 'newest',
                'min_price' => $filters['min_price'] ?? null,
                'max_price' => $filters['max_price'] ?? null,
                'brand' => $filters['brand'] ?? null,
            ],
            'default_no_image' => asset('images/no_images.jpeg'),
        ]);
        } catch (\ValidationException $e) {
            return back()->withErrors($e->message());
        }
    }

    public function show(Product $product): Response
    {
        abort_unless($product->is_active && $product->is_approved && ! $product->trashed(), 404);

        $product->load(Schema::hasColumn('products', 'brand_id') ? ['category:id,name', 'brand:id,name'] : ['category:id,name']);

        $related = Product::query()
            ->where('is_active', true)
            ->whereKeyNot($product->id)
            ->when($product->category_id, fn (Builder $query) => $query->where('category_id', $product->category_id))
            ->with(Schema::hasColumn('products', 'brand_id') ? ['category:id,name', 'brand:id,name'] : ['category:id,name'])
            ->latest()
            ->limit(4)
            ->get(['id', 'name', 'price', 'image', 'description', 'category_id', 'stock_quantity'])
            ->map(fn (Product $relatedProduct): array => $this->present($relatedProduct))
            ->values();

        return Inertia::render('products/show', [
            'product' => $this->present($product),
            'related' => $related,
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
            'category_id' => $product->category_id,
            'brand' => $product->relationLoaded('brand') ? $product->brand?->name : null,
            'stock_quantity' => $product->stock_quantity,
        ];
    }
}
