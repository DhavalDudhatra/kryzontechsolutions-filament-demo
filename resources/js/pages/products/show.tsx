import { useCart } from '@/hooks/use-cart';
import { formatCurrency, formatDate } from '@/lib/format';
import { checkout } from '@/routes';
import { index as productsIndex, show as productShow } from '@/routes/products';
import { Head, Link, router } from '@inertiajs/react';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import ProductCard from '@/components/ui/product-card-premium';
import {
    ArrowLeft,
    Check,
    ChevronDown,
    Minus,
    Plus,
    RotateCcw,
    ShieldCheck,
    ShoppingCart,
    Star,
    Truck,
} from 'lucide-react';
import { useState } from 'react';

type ProductImage = string | { url?: string | null; image?: string | null; alt_text?: string | null };

type Variant = {
    id: number;
    name?: string | null;
    size?: string | null;
    color?: string | null;
    price?: number | string | null;
    stock_quantity?: number | null;
    image?: string | null;
};

type Review = {
    id?: number;
    name?: string | null;
    customer_name?: string | null;
    city?: string | null;
    rating: number;
    comment?: string | null;
};

type Product = {
    id: number;
    name: string;
    price: number | string;
    image: string | null;
    description: string;
    category: string | null;
    category_id: number | null;
    stock_quantity: number;
    brand?: string | null;
    rating?: number | null;
    reviews_count?: number | null;
    compare_at_price?: number | string | null;
    mrp?: number | string | null;
    images?: ProductImage[] | null;
    variants?: Variant[] | null;
    reviews?: Review[] | null;
};

type RelatedProduct = {
    id: number;
    name: string;
    price: number | string;
    image: string | null;
    category?: string | null;
    rating?: number | null;
    reviews_count?: number | null;
    compare_at_price?: number | string | null;
    stock_quantity?: number;
};

function initials(name: string): string {
    const parts = name.trim().split(/\s+/).filter(Boolean);
    if (parts.length === 0) {
        return '?';
    }
    if (parts.length === 1) {
        return parts[0].slice(0, 2).toUpperCase();
    }
    return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
}

function toImageSrc(image: ProductImage | null | undefined, fallback: string): string {
    if (!image) {
        return fallback;
    }
    if (typeof image === 'string') {
        return image || fallback;
    }
    return image.url || image.image || fallback;
}

export default function ProductShow({
    product,
    related = [],
    default_no_image,
    variants: variantsProp,
    reviews: reviewsProp,
}: {
    product: Product;
    related?: RelatedProduct[];
    default_no_image: string;
    variants?: Variant[];
    reviews?: Review[];
}) {
    const cart = useCart();
    const [quantity, setQuantity] = useState(1);
    const [activeImage, setActiveImage] = useState(0);
    const [pincode, setPincode] = useState('');
    const [deliveryDate, setDeliveryDate] = useState<string | null>(null);
    const [pincodeError, setPincodeError] = useState<string | null>(null);
    const [openDetails, setOpenDetails] = useState(true);
    const [openCare, setOpenCare] = useState(false);
    const [openReturns, setOpenReturns] = useState(false);
    const [openShipping, setOpenShipping] = useState(false);

    const variants = variantsProp ?? product.variants ?? [];
    const reviews = reviewsProp ?? product.reviews ?? [];
    const safeReviews = Array.isArray(reviews) ? reviews : [];
    const relatedProducts = Array.isArray(related) ? related : [];

    const gallerySource =
        product.images && product.images.length > 0 ? product.images : [product.image];
    const images = gallerySource
        .map((image) => toImageSrc(image, default_no_image))
        .filter(Boolean);
    const gallery = images.length > 0 ? images : [default_no_image];

    const sizes = [...new Set(variants.map((variant) => variant.size).filter(Boolean))] as string[];
    const colors = [...new Set(variants.map((variant) => variant.color).filter(Boolean))] as string[];

    const [selectedSize, setSelectedSize] = useState<string | null>(sizes.length > 0 ? sizes[0] : null);
    const [selectedColor, setSelectedColor] = useState<string | null>(colors.length > 0 ? colors[0] : null);

    const selectedVariant =
        variants.find((variant) => {
            const sizeOk = sizes.length === 0 || variant.size === selectedSize;
            const colorOk = colors.length === 0 || variant.color === selectedColor;
            return sizeOk && colorOk;
        }) ?? (variants.length > 0 ? variants[0] : undefined);

    const currentPrice = selectedVariant?.price != null ? selectedVariant.price : product.price;
    const currentStock =
        selectedVariant?.stock_quantity != null ? selectedVariant.stock_quantity : product.stock_quantity;
    const inStock = Number(currentStock) > 0;

    const compareAt = product.compare_at_price ?? product.mrp ?? null;
    const compareNumber = compareAt != null ? Number(compareAt) : null;
    const priceNumber = Number(currentPrice);
    const hasCompare = compareNumber !== null && !Number.isNaN(compareNumber) && compareNumber > priceNumber;
    const discountPercent =
        hasCompare && compareNumber ? Math.round((1 - priceNumber / compareNumber) * 100) : 0;

    const handleCheck = () => {
        if (!/^\d{6}$/.test(pincode.trim())) {
            setPincodeError('Enter a valid 6-digit pincode');
            setDeliveryDate(null);
            return;
        }
        setPincodeError(null);
        const date = new Date();
        date.setDate(date.getDate() + 4);
        setDeliveryDate(date.toISOString());
    };

    const handleAddToCart = () => {
        if (!inStock) {
            return;
        }
        cart.add(
            {
                id: product.id,
                name: product.name,
                price: priceNumber,
                image: selectedVariant?.image || product.image,
                stock_quantity: Number(currentStock) > 0 ? Number(currentStock) : 1,
            },
            quantity,
        );
    };

    const handleBuyNow = () => {
        if (!inStock) {
            return;
        }
        cart.add(
            {
                id: product.id,
                name: product.name,
                price: priceNumber,
                image: selectedVariant?.image || product.image,
                stock_quantity: Number(currentStock) > 0 ? Number(currentStock) : 1,
            },
            quantity,
        );
        router.visit(
            checkout.url({
                query: { cart: JSON.stringify([{ product_id: product.id, quantity }]) },
            }),
        );
    };

    const ratingValue = product.rating != null ? Number(product.rating) : 0;
    const hasRating = product.rating != null || (product.reviews_count ?? 0) > 0;

    return (
        <>
            <Head title={product.name}>
                <meta name="description" content={product.description || `Buy ${product.name} online.`} />
            </Head>
            <main className="min-h-screen bg-background px-4 py-8 text-foreground sm:px-6 sm:py-10 pb-24 md:pb-0">
                <div className="mx-auto max-w-7xl">
                    <nav
                        aria-label="Breadcrumb"
                        className="flex flex-wrap items-center gap-1.5 text-xs text-muted-foreground"
                    >
                        <Link
                            href={productsIndex.url()}
                            className="inline-flex items-center gap-1 font-semibold hover:text-foreground"
                        >
                            <ArrowLeft aria-hidden="true" className="size-3.5" /> All products
                        </Link>
                        {product.category && (
                            <>
                                <span aria-hidden="true">/</span>
                                <Link
                                    href={
                                        product.category_id
                                            ? productsIndex.url({ query: { category: product.category_id } })
                                            : productsIndex.url()
                                    }
                                    className="hover:text-foreground"
                                >
                                    {product.category}
                                </Link>
                            </>
                        )}
                        <span aria-hidden="true">/</span>
                        <span className="line-clamp-1">{product.name}</span>
                    </nav>

                    <div className="mt-8 grid gap-8 md:grid-cols-2">
                        {/* Product gallery */}
                        <div className="space-y-4">
                            <div className="group relative aspect-square overflow-hidden rounded-md border border-border bg-card">
                                <img
                                    src={gallery[activeImage]}
                                    alt={product.name}
                                    loading="lazy"
                                    decoding="async"
                                    className="size-full object-contain transition-transform duration-300 ease-out group-hover:scale-[1.03]"
                                />
                            </div>

                            {gallery.length > 1 && (
                                <div className="flex gap-2 overflow-x-auto pb-1">
                                    {gallery.map((src, index) => (
                                        <button
                                            key={`${src}-${index}`}
                                            type="button"
                                            onClick={() => setActiveImage(index)}
                                            aria-label={`View image ${index + 1}`}
                                            className={`shrink-0 overflow-hidden rounded-md border ${
                                                index === activeImage ? 'border-primary' : 'border-border'
                                            } size-16 bg-card`}
                                        >
                                            <img
                                                src={src}
                                                alt=""
                                                loading="lazy"
                                                decoding="async"
                                                className="size-full object-cover"
                                            />
                                        </button>
                                    ))}
                                </div>
                            )}
                        </div>

                        {/* Product details */}
                        <div>
                            <h1 className="text-xl font-semibold leading-tight tracking-tight">{product.name}</h1>
                            <p className="mt-1 text-xs text-muted-foreground">
                                {product.brand ? `${product.brand} · ` : ''}
                                {product.category ?? ''}
                            </p>

                            {hasRating && (
                                <div className="mt-2 flex items-center gap-1 text-xs text-muted-foreground">
                                    {Array.from({ length: 5 }).map((_, index) => (
                                        <Star
                                            key={index}
                                            aria-hidden="true"
                                            className={`size-4 ${
                                                index < Math.round(ratingValue)
                                                    ? 'fill-accent text-accent'
                                                    : 'text-border'
                                            }`}
                                        />
                                    ))}
                                    {typeof product.reviews_count === 'number' && product.reviews_count > 0 && (
                                        <span>({product.reviews_count})</span>
                                    )}
                                </div>
                            )}

                            <div className="mt-3 flex flex-wrap items-baseline gap-2">
                                <span className="text-2xl font-bold tabular-nums">{formatCurrency(currentPrice)}</span>
                                {hasCompare && compareNumber !== null && (
                                    <span className="text-sm text-muted-foreground line-through">
                                        {formatCurrency(compareNumber)}
                                    </span>
                                )}
                                {discountPercent > 0 && (
                                    <span className="text-sm font-medium text-success">{discountPercent}% off</span>
                                )}
                            </div>

                            {product.description && (
                                <p className="mt-3 text-sm leading-6 text-muted-foreground">{product.description}</p>
                            )}

                            {inStock ? (
                                <p className="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-success">
                                    <Check aria-hidden="true" className="size-4" /> In stock
                                    {Number(currentStock) <= 10 && Number(currentStock) > 0
                                        ? ` · Only ${currentStock} left`
                                        : ''}
                                </p>
                            ) : (
                                <p className="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-error">
                                    <Minus aria-hidden="true" className="size-4" /> Currently out of stock
                                </p>
                            )}

                            {sizes.length > 0 && (
                                <div className="mt-4">
                                    <p className="mb-2 text-xs font-medium text-muted-foreground">Size</p>
                                    <div className="flex flex-wrap gap-2">
                                        {sizes.map((size) => (
                                            <button
                                                key={size}
                                                type="button"
                                                onClick={() => setSelectedSize(size)}
                                                className={`rounded-md border px-3 py-1.5 text-sm transition-colors ${
                                                    selectedSize === size
                                                        ? 'border-primary bg-primary text-primary-foreground'
                                                        : 'border-border bg-card text-foreground hover:bg-muted'
                                                }`}
                                            >
                                                {size}
                                            </button>
                                        ))}
                                    </div>
                                </div>
                            )}

                            {colors.length > 0 && (
                                <div className="mt-4">
                                    <p className="mb-2 text-xs font-medium text-muted-foreground">Color</p>
                                    <div className="flex flex-wrap gap-2">
                                        {colors.map((color) => (
                                            <button
                                                key={color}
                                                type="button"
                                                onClick={() => setSelectedColor(color)}
                                                className={`rounded-md border px-3 py-1.5 text-sm transition-colors ${
                                                    selectedColor === color
                                                        ? 'border-primary bg-primary text-primary-foreground'
                                                        : 'border-border bg-card text-foreground hover:bg-muted'
                                                }`}
                                            >
                                                {color}
                                            </button>
                                        ))}
                                    </div>
                                </div>
                            )}

                            <div className="mt-4 flex items-center gap-2">
                                <button
                                    type="button"
                                    onClick={() => setQuantity((q) => Math.max(1, q - 1))}
                                    aria-label="Decrease quantity"
                                    disabled={quantity <= 1}
                                    className="flex size-10 items-center justify-center rounded-md border border-border transition-colors hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                                >
                                    <Minus aria-hidden="true" className="size-4" />
                                </button>
                                <span className="w-10 text-center text-sm font-semibold tabular-nums">{quantity}</span>
                                <button
                                    type="button"
                                    onClick={() =>
                                        setQuantity((q) => Math.min(Number(currentStock) || 1, q + 1))
                                    }
                                    aria-label="Increase quantity"
                                    disabled={quantity >= Number(currentStock)}
                                    className="flex size-10 items-center justify-center rounded-md border border-border transition-colors hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                                >
                                    <Plus aria-hidden="true" className="size-4" />
                                </button>
                            </div>

                            <div className="mt-4">
                                <p className="mb-2 text-xs font-medium text-muted-foreground">Check delivery</p>
                                <div className="flex gap-2">
                                    <input
                                        type="text"
                                        value={pincode}
                                        onChange={(event) => setPincode(event.target.value)}
                                        placeholder="Enter pincode"
                                        className="h-10 flex-1 rounded-md border border-border bg-card px-3 text-sm outline-none focus-visible:outline-2 focus-visible:outline-ring"
                                    />
                                    <button
                                        type="button"
                                        onClick={handleCheck}
                                        className="h-10 rounded-md border border-border bg-card px-4 text-sm font-medium transition-colors hover:bg-muted"
                                    >
                                        Check
                                    </button>
                                </div>
                                {pincodeError && <p className="mt-1 text-xs text-error">{pincodeError}</p>}
                                {deliveryDate && (
                                    <p className="mt-1 text-xs text-success">
                                        Estimated delivery by {formatDate(deliveryDate)}
                                    </p>
                                )}
                            </div>

                            <div className="mt-6 flex flex-col gap-2 sm:flex-row">
                                <button
                                    type="button"
                                    onClick={handleAddToCart}
                                    disabled={!inStock}
                                    className="flex h-10 w-full items-center justify-center gap-2 rounded-md bg-accent px-4 text-sm font-bold text-accent-foreground transition-colors hover:bg-accent/90 disabled:cursor-not-allowed disabled:opacity-50 sm:flex-1"
                                >
                                    <ShoppingCart aria-hidden="true" className="size-4" /> Add to cart
                                </button>
                                <button
                                    type="button"
                                    onClick={handleBuyNow}
                                    disabled={!inStock}
                                    className="flex h-10 w-full items-center justify-center gap-2 rounded-md border border-primary bg-transparent px-4 text-sm font-semibold text-primary transition-colors hover:bg-primary hover:text-primary-foreground disabled:cursor-not-allowed disabled:opacity-50 sm:flex-1"
                                >
                                    Buy now
                                </button>
                            </div>

                            <div className="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <div className="flex items-center gap-2 text-xs text-muted-foreground">
                                    <Truck aria-hidden="true" className="size-4 text-accent" />
                                    <span>Free delivery over ₹500</span>
                                </div>
                                <div className="flex items-center gap-2 text-xs text-muted-foreground">
                                    <RotateCcw aria-hidden="true" className="size-4 text-accent" />
                                    <span>7-day returns</span>
                                </div>
                                <div className="flex items-center gap-2 text-xs text-muted-foreground">
                                    <ShieldCheck aria-hidden="true" className="size-4 text-accent" />
                                    <span>Secure payments</span>
                                </div>
                            </div>

                            <div className="mt-6 divide-y divide-border border-y border-border">
                                <Collapsible open={openDetails} onOpenChange={setOpenDetails}>
                                    <CollapsibleTrigger className="flex w-full items-center justify-between py-3 text-left text-sm font-semibold">
                                        Details
                                        <ChevronDown
                                            aria-hidden="true"
                                            className={`size-4 transition-transform ${openDetails ? 'rotate-180' : ''}`}
                                        />
                                    </CollapsibleTrigger>
                                    <CollapsibleContent className="pb-4 text-sm leading-6 text-muted-foreground">
                                        {product.description || 'No additional details available.'}
                                    </CollapsibleContent>
                                </Collapsible>

                                <Collapsible open={openCare} onOpenChange={setOpenCare}>
                                    <CollapsibleTrigger className="flex w-full items-center justify-between py-3 text-left text-sm font-semibold">
                                        Care
                                        <ChevronDown
                                            aria-hidden="true"
                                            className={`size-4 transition-transform ${openCare ? 'rotate-180' : ''}`}
                                        />
                                    </CollapsibleTrigger>
                                    <CollapsibleContent className="pb-4 text-sm leading-6 text-muted-foreground">
                                        Handle with care. Follow the wash and care instructions on the label. Store in a
                                        cool, dry place away from direct sunlight.
                                    </CollapsibleContent>
                                </Collapsible>

                                <Collapsible open={openReturns} onOpenChange={setOpenReturns}>
                                    <CollapsibleTrigger className="flex w-full items-center justify-between py-3 text-left text-sm font-semibold">
                                        Returns
                                        <ChevronDown
                                            aria-hidden="true"
                                            className={`size-4 transition-transform ${openReturns ? 'rotate-180' : ''}`}
                                        />
                                    </CollapsibleTrigger>
                                    <CollapsibleContent className="pb-4 text-sm leading-6 text-muted-foreground">
                                        7-day easy returns. Items must be unused, unwashed and in original packaging.
                                        Refunds are processed to the original payment method.
                                    </CollapsibleContent>
                                </Collapsible>

                                <Collapsible open={openShipping} onOpenChange={setOpenShipping}>
                                    <CollapsibleTrigger className="flex w-full items-center justify-between py-3 text-left text-sm font-semibold">
                                        Shipping
                                        <ChevronDown
                                            aria-hidden="true"
                                            className={`size-4 transition-transform ${openShipping ? 'rotate-180' : ''}`}
                                        />
                                    </CollapsibleTrigger>
                                    <CollapsibleContent className="pb-4 text-sm leading-6 text-muted-foreground">
                                        Free delivery on orders over ₹500. Standard delivery in 3-5 business days.
                                        Express delivery available at checkout.
                                    </CollapsibleContent>
                                </Collapsible>
                            </div>

                            {safeReviews.length > 0 && (
                                <section className="mt-10">
                                    <h2 className="text-xl font-semibold tracking-tight mb-4">Reviews</h2>
                                    <div className="grid gap-4 sm:grid-cols-2">
                                        {safeReviews.map((review, index) => {
                                            const name =
                                                (review.name || review.customer_name || 'Customer').trim() || 'Customer';
                                            const rating = Math.max(0, Math.min(5, Number(review.rating) || 0));
                                            return (
                                                <article
                                                    key={review.id ?? index}
                                                    className="rounded-md border border-border bg-card p-4"
                                                >
                                                    <div className="flex items-center gap-3">
                                                        <span className="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-semibold text-primary-foreground">
                                                            {initials(name)}
                                                        </span>
                                                        <div className="min-w-0">
                                                            <p className="truncate text-sm font-semibold text-foreground">
                                                                {name}
                                                            </p>
                                                            {review.city && (
                                                                <p className="truncate text-xs text-muted-foreground">
                                                                    {review.city}
                                                                </p>
                                                            )}
                                                        </div>
                                                    </div>
                                                    <div className="mt-3 flex items-center gap-1">
                                                        {Array.from({ length: 5 }).map((_, i) => (
                                                            <Star
                                                                key={i}
                                                                aria-hidden="true"
                                                                className={`size-4 ${
                                                                    i < rating ? 'fill-accent text-accent' : 'text-border'
                                                                }`}
                                                            />
                                                        ))}
                                                    </div>
                                                    {review.comment && (
                                                        <p className="mt-3 text-sm leading-6 text-muted-foreground">
                                                            {review.comment}
                                                        </p>
                                                    )}
                                                    <p className="mt-3 text-xs font-medium text-success">
                                                        Verified purchase
                                                    </p>
                                                </article>
                                            );
                                        })}
                                    </div>
                                </section>
                            )}

                            {relatedProducts.length > 0 && (
                                <section className="mt-10">
                                    <h2 className="text-xl font-semibold tracking-tight mb-4">Complete the look</h2>
                                    <div className="grid grid-cols-2 gap-3 md:grid-cols-4">
                                        {relatedProducts.map((item) => (
                                            <ProductCard
                                                key={item.id}
                                                product={{
                                                    id: item.id,
                                                    name: item.name,
                                                    price: item.price,
                                                    image: item.image,
                                                    category: item.category ?? undefined,
                                                    rating: item.rating ?? undefined,
                                                    reviews_count: item.reviews_count ?? undefined,
                                                    compare_at_price: item.compare_at_price ?? undefined,
                                                    stock_quantity: item.stock_quantity ?? 0,
                                                }}
                                            />
                                        ))}
                                    </div>
                                </section>
                            )}
                        </div>
                    </div>
                </div>
            </main>

            <div className="fixed inset-x-0 bottom-[calc(3.5rem+env(safe-area-inset-bottom))] z-40 border-t border-border bg-card p-3 md:hidden">
                <div className="mx-auto flex max-w-7xl items-center gap-3">
                    <span className="text-lg font-bold tabular-nums">{formatCurrency(currentPrice)}</span>
                    <button
                        type="button"
                        onClick={handleAddToCart}
                        disabled={!inStock}
                        className="flex h-10 flex-1 items-center justify-center gap-2 rounded-md bg-accent text-sm font-bold text-accent-foreground transition-colors hover:bg-accent/90 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <ShoppingCart aria-hidden="true" className="size-4" /> Add to cart
                    </button>
                </div>
            </div>
        </>
    );
}
