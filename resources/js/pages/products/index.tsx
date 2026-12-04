import { Head, router } from '@inertiajs/react';
import { index as productsIndex } from '@/routes/products';
import ProductCard from '@/components/ui/product-card-premium';
import { EmptyState } from '@/components/empty-state';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import { Sheet, SheetContent, SheetHeader, SheetTitle, SheetTrigger } from '@/components/ui/sheet';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import {
    ChevronDown,
    Filter,
    Package,
    SearchX,
    SlidersHorizontal,
    X,
} from 'lucide-react';
import { useState } from 'react';

type Product = {
    id: number;
    name: string;
    price: number | string;
    compare_at_price?: number | string | null;
    image: string | null;
    category?: string | null;
    category_id?: number | null;
    rating?: number | null;
    reviews_count?: number | null;
    badge?: string | null;
    in_stock?: boolean;
    stock_quantity?: number;
    stock?: number;
    wishlisted?: boolean;
    brand?: string | null;
};

type Category = {
    id: number;
    name: string;
    image?: string | null;
};

type PaginatorLink = {
    url: string | null;
    label: string;
    active: boolean;
};

type ProductPaginator = {
    data: Product[];
    current_page: number;
    last_page: number;
    next_page_url: string | null;
    prev_page_url: string | null;
    links: PaginatorLink[];
    total: number;
    per_page: number;
    from: number | null;
    to: number | null;
};

type Filters = {
    search?: string | null;
    category?: number | null;
    sort?: string | null;
    min_price?: string | number | null;
    max_price?: string | number | null;
    brand?: string | null;
};

interface Props {
    products: Product[] | ProductPaginator;
    categories?: Category[];
    filters?: Filters;
    sort?: string;
    default_no_image?: string;
}

const SORT_OPTIONS = [
    { value: 'newest', label: 'Newest' },
    { value: 'price_low', label: 'Price: Low to high' },
    { value: 'price_high', label: 'Price: High to low' },
    { value: 'name', label: 'Name: A to Z' },
];

function isPaginator(value: Product[] | ProductPaginator): value is ProductPaginator {
    return !Array.isArray(value) && Array.isArray((value as ProductPaginator).data);
}

function productImage(product: Product, fallback: string) {
    return product.image || fallback;
}

export default function ProductsIndex({
    products,
    categories,
    filters,
    sort,
    default_no_image,
}: Props) {
    const safeCategories = Array.isArray(categories) ? categories : [];
    const fallback = default_no_image || '/no-image.jpeg';

    const paginator = isPaginator(products) ? products : null;
    const productList = paginator ? paginator.data : (Array.isArray(products) ? products : []);

    const currentFilters: Filters = filters ?? {};
    const currentSort = sort ?? currentFilters.sort ?? 'newest';
    const currentCategory =
        currentFilters.category != null ? Number(currentFilters.category) : null;
    const currentSearch = currentFilters.search ?? null;
    const currentBrand = currentFilters.brand ?? null;
    const currentMinPrice = currentFilters.min_price ?? '';
    const currentMaxPrice = currentFilters.max_price ?? '';

    const [minPrice, setMinPrice] = useState<string>(String(currentMinPrice ?? ''));
    const [maxPrice, setMaxPrice] = useState<string>(String(currentMaxPrice ?? ''));
    const [filtersOpen, setFiltersOpen] = useState(false);

    const activeCategory = safeCategories.find((c) => c.id === currentCategory) ?? null;

    const brands = Array.from(
        new Set(productList.map((p) => p.brand).filter((b): b is string => Boolean(b))),
    );

    const navigateWith = (patch: Record<string, unknown>) => {
        const next: Record<string, unknown> = {
            search: currentSearch || undefined,
            category: currentCategory || undefined,
            sort: currentSort || undefined,
            min_price: currentMinPrice || undefined,
            max_price: currentMaxPrice || undefined,
            brand: currentBrand || undefined,
            ...patch,
        };

        const cleaned: Record<string, string | number> = {};
        Object.entries(next).forEach(([key, value]) => {
            if (value !== null && value !== undefined && value !== '') {
                cleaned[key] = value as string | number;
            }
        });

        router.get(productsIndex.url(), cleaned, {
            preserveState: true,
            preserveScroll: true,
        });
    };

    const chips: { key: string; label: string; onRemove: () => void }[] = [];
    if (currentSearch) {
        chips.push({
            key: 'search',
            label: `Search: ${currentSearch}`,
            onRemove: () => navigateWith({ search: null }),
        });
    }
    if (activeCategory) {
        chips.push({
            key: 'category',
            label: activeCategory.name,
            onRemove: () => navigateWith({ category: null }),
        });
    }
    if (currentSort && currentSort !== 'newest') {
        const sortLabel = SORT_OPTIONS.find((o) => o.value === currentSort)?.label ?? currentSort;
        chips.push({
            key: 'sort',
            label: sortLabel,
            onRemove: () => navigateWith({ sort: 'newest' }),
        });
    }
    if (currentMinPrice || currentMaxPrice) {
        chips.push({
            key: 'price',
            label: `Price: ${currentMinPrice || '0'} – ${currentMaxPrice || '∞'}`,
            onRemove: () => navigateWith({ min_price: null, max_price: null }),
        });
    }
    if (currentBrand) {
        chips.push({
            key: 'brand',
            label: currentBrand,
            onRemove: () => navigateWith({ brand: null }),
        });
    }

    const handleLoadMore = () => {
        if (!paginator?.next_page_url) return;
        router.visit(paginator.next_page_url, {
            preserveState: true,
            preserveScroll: true,
        });
    };

    const FilterPanel = (
        <div className="space-y-4">
            {/* Category */}
            <Collapsible defaultOpen>
                <CollapsibleTrigger className="flex w-full items-center justify-between py-2 text-sm font-semibold">
                    Category
                    <ChevronDown className="size-4 transition-transform" aria-hidden="true" />
                </CollapsibleTrigger>
                <CollapsibleContent className="space-y-1 pt-2">
                    <button
                        type="button"
                        onClick={() => navigateWith({ category: null })}
                        className={`block w-full rounded-md px-2 py-1.5 text-left text-sm transition-colors ${
                            currentCategory === null
                                ? 'bg-primary text-primary-foreground'
                                : 'hover:bg-muted'
                        }`}
                    >
                        All categories
                    </button>
                    {safeCategories.map((category) => (
                        <button
                            key={category.id}
                            type="button"
                            onClick={() => navigateWith({ category: category.id })}
                            className={`block w-full rounded-md px-2 py-1.5 text-left text-sm transition-colors ${
                                currentCategory === category.id
                                    ? 'bg-primary text-primary-foreground'
                                    : 'hover:bg-muted'
                            }`}
                        >
                            {category.name}
                        </button>
                    ))}
                </CollapsibleContent>
            </Collapsible>

            {/* Price range */}
            <Collapsible defaultOpen>
                <CollapsibleTrigger className="flex w-full items-center justify-between py-2 text-sm font-semibold">
                    Price range
                    <ChevronDown className="size-4" aria-hidden="true" />
                </CollapsibleTrigger>
                <CollapsibleContent className="space-y-2 pt-2">
                    <div className="flex gap-2">
                        <input
                            type="number"
                            min={0}
                            placeholder="Min"
                            value={minPrice}
                            onChange={(e) => setMinPrice(e.target.value)}
                            className="h-9 w-full rounded-md border border-border bg-card px-2 text-sm outline-none focus-visible:outline-2 focus-visible:outline-ring"
                        />
                        <input
                            type="number"
                            min={0}
                            placeholder="Max"
                            value={maxPrice}
                            onChange={(e) => setMaxPrice(e.target.value)}
                            className="h-9 w-full rounded-md border border-border bg-card px-2 text-sm outline-none focus-visible:outline-2 focus-visible:outline-ring"
                        />
                    </div>
                    <Button
                        type="button"
                        size="sm"
                        className="w-full"
                        onClick={() => navigateWith({ min_price: minPrice || null, max_price: maxPrice || null })}
                    >
                        Apply
                    </Button>
                </CollapsibleContent>
            </Collapsible>

            {/* Brand */}
            <Collapsible defaultOpen>
                <CollapsibleTrigger className="flex w-full items-center justify-between py-2 text-sm font-semibold">
                    Brand
                    <ChevronDown className="size-4" aria-hidden="true" />
                </CollapsibleTrigger>
                <CollapsibleContent className="space-y-1 pt-2">
                    {brands.length === 0 && (
                        <p className="px-2 text-xs text-muted-foreground">No brands available</p>
                    )}
                    {brands.map((brand) => (
                        <button
                            key={brand}
                            type="button"
                            onClick={() => navigateWith({ brand: currentBrand === brand ? null : brand })}
                            className={`block w-full rounded-md px-2 py-1.5 text-left text-sm transition-colors ${
                                currentBrand === brand
                                    ? 'bg-primary text-primary-foreground'
                                    : 'hover:bg-muted'
                            }`}
                        >
                            {brand}
                        </button>
                    ))}
                </CollapsibleContent>
            </Collapsible>
        </div>
    );

    return (
        <>
            <Head title="Products" />
            <main className="py-8 bg-background text-foreground">
                <div className="container-site">
                    {/* Category banner */}
                    {activeCategory && (
                        <div className="mb-6 overflow-hidden rounded-md border border-border bg-card">
                            <div className="flex items-center gap-4 p-4">
                                {activeCategory.image && (
                                    <img
                                        src={activeCategory.image}
                                        alt={activeCategory.name}
                                        className="size-16 rounded-md object-cover"
                                    />
                                )}
                                <div>
                                    <h1 className="text-xl font-semibold">{activeCategory.name}</h1>
                                    <p className="text-sm text-muted-foreground">
                                        {paginator?.total ?? productList.length} products
                                    </p>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Top controls */}
                    <div className="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div className="flex items-center gap-2">
                            <h1 className="text-xl font-semibold">
                                {activeCategory ? activeCategory.name : 'All products'}
                            </h1>
                            <span className="text-sm text-muted-foreground">
                                ({paginator?.total ?? productList.length})
                            </span>
                        </div>

                        <div className="flex items-center gap-2">
                            {/* Mobile filter button */}
                            <Sheet open={filtersOpen} onOpenChange={setFiltersOpen}>
                                <SheetTrigger asChild>
                                    <Button variant="outline" size="sm" className="md:hidden">
                                        <SlidersHorizontal className="size-4" aria-hidden="true" />
                                        Filters
                                    </Button>
                                </SheetTrigger>
                                <SheetContent side="bottom" className="max-h-[80vh] overflow-y-auto">
                                    <SheetHeader>
                                        <SheetTitle>Filters</SheetTitle>
                                    </SheetHeader>
                                    {FilterPanel}
                                </SheetContent>
                            </Sheet>

                            <Select value={currentSort} onValueChange={(value) => navigateWith({ sort: value })}>
                                <SelectTrigger className="w-[180px]">
                                    <SelectValue placeholder="Sort" />
                                </SelectTrigger>
                                <SelectContent>
                                    {SORT_OPTIONS.map((option) => (
                                        <SelectItem key={option.value} value={option.value}>
                                            {option.label}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    {/* Active filter chips */}
                    {chips.length > 0 && (
                        <div className="mb-4 flex flex-wrap gap-2">
                            {chips.map((chip) => (
                                <Badge
                                    key={chip.key}
                                    variant="default"
                                    className="flex items-center gap-1 pr-1"
                                >
                                    {chip.label}
                                    <button
                                        type="button"
                                        onClick={chip.onRemove}
                                        aria-label={`Remove ${chip.label}`}
                                        className="rounded-full p-0.5 hover:bg-muted"
                                    >
                                        <X className="size-3" aria-hidden="true" />
                                    </button>
                                </Badge>
                            ))}
                            {chips.length > 1 && (
                                <Button
                                    variant="ghost"
                                    size="sm"
                                    onClick={() =>
                                        navigateWith({
                                            search: null,
                                            category: null,
                                            sort: 'newest',
                                            min_price: null,
                                            max_price: null,
                                            brand: null,
                                        })
                                    }
                                >
                                    Clear all
                                </Button>
                            )}
                        </div>
                    )}

                    <div className="grid gap-6 md:grid-cols-[240px_1fr]">
                        {/* Desktop sidebar */}
                        <aside className="hidden md:block">
                            <div className="sticky top-20 rounded-md border border-border bg-card p-4">
                                <div className="mb-3 flex items-center gap-2 text-sm font-semibold">
                                    <Filter className="size-4" aria-hidden="true" />
                                    Filters
                                </div>
                                {FilterPanel}
                            </div>
                        </aside>

                        {/* Grid */}
                        <section>
                            {productList.length === 0 ? (
                                <EmptyState
                                    icon={<SearchX className="size-16 text-muted-foreground" />}
                                    title="No products found"
                                    description="Try adjusting your filters or search terms."
                                    actionLabel="Clear filters"
                                    actionHref={productsIndex.url()}
                                />
                            ) : (
                                <>
                                    <div className="grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-5">
                                        {productList.map((product) => (
                                            <ProductCard
                                                key={product.id}
                                                product={{
                                                    id: product.id,
                                                    name: product.name,
                                                    price: product.price,
                                                    image: product.image,
                                                    category: product.category ?? undefined,
                                                    rating: product.rating ?? undefined,
                                                    reviews_count: product.reviews_count ?? undefined,
                                                    badge: product.badge ?? undefined,
                                                    stock_quantity: product.stock_quantity ?? product.stock ?? 0,
                                                    in_stock: product.in_stock,
                                                    wishlisted: product.wishlisted,
                                                }}
                                            />
                                        ))}
                                    </div>

                                    {/* Load more */}
                                    {paginator && paginator.last_page > 1 && (
                                        <div className="mt-6 flex flex-col items-center gap-2">
                                            <Button
                                                variant="outline"
                                                onClick={handleLoadMore}
                                                disabled={!paginator.next_page_url}
                                            >
                                                Load more
                                            </Button>
                                            <p className="text-xs text-muted-foreground">
                                                Page {paginator.current_page} of {paginator.last_page}
                                            </p>
                                        </div>
                                    )}
                                </>
                            )}
                        </section>
                    </div>
                </div>
            </main>
        </>
    );
}
