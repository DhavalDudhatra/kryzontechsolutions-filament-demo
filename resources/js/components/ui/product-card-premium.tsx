import { useState } from 'react';
import { Link } from '@inertiajs/react';
import { Check, Star, Heart, Tag, Truck } from 'lucide-react';
import { useCart } from '@/hooks/use-cart';
import { formatCurrency } from '@/lib/format';
import { show as productShow } from '@/routes/products';

export type Product = {
    id: number;
    name: string;
    price: number | string;
    compare_at_price?: number | string | null;
    image: string | null;
    category?: string | null;
    rating?: number | null;
    reviews_count?: number | null;
    badge?: string | null;
    in_stock?: boolean;
    stock_quantity?: number;
    stock?: number;
    wishlisted?: boolean;
    // New premium fields
    short_description?: string;
    showQuickView?: boolean;
};

export type ProductCardPremiumProps = {
    product: Product;
    onAddToCart?: (productId: number) => void;
    onWishlistToggle?: (productId: number) => void;
    wishlistUrl?: string;
    showQuickView?: boolean;
};

type AddState = 'idle' | 'added';

export default function ProductCardPremium({
    product,
    onAddToCart,
    onWishlistToggle,
}: ProductCardPremiumProps) {
    const { add } = useCart();
    const [addState, setAddState] = useState<AddState>('idle');
    const [wishlisted, setWishlisted] = useState<boolean>(Boolean(product.wishlisted));

    const stockValue = product.stock_quantity ?? product.stock ?? 0;
    const inStock = product.in_stock === undefined ? stockValue > 0 : Boolean(product.in_stock);
    const compareAt = product.compare_at_price != null ? Number(product.compare_at_price) : null;
    const priceNumber = Number(product.price);
    const hasCompare = compareAt !== null && compareAt > priceNumber;
    const discountPercent = hasCompare && compareAt ? Math.round((1 - priceNumber / compareAt) * 100) : 0;

    // Determine if there's a second image for hover
    const hasSecondImage = product.image && product.image.includes('-2') || false;
    const hoverImage = hasSecondImage && product.image ? product.image.replace('.jpg', '-2.jpg') : undefined;

    const handleAddToCart = () => {
        if (!inStock || addState === 'added') return;

        const showAddedState = () => {
            setAddState('added');
            window.setTimeout(() => setAddState('idle'), 1600);
        };

        if (onAddToCart) {
            onAddToCart(product.id);
            showAddedState();
            return;
        }

        add({
            id: product.id,
            name: product.name,
            price: priceNumber,
            image: product.image,
            stock_quantity: stockValue > 0 ? stockValue : 1,
        });
        showAddedState();
    };

    const handleWishlist = (event: React.MouseEvent<HTMLButtonElement>) => {
        event.preventDefault();
        event.stopPropagation();
        setWishlisted((current) => !current);
        onWishlistToggle?.(product.id);
    };

    const imageSrc = product.image || '/no-image.jpeg';

    return (
        <article className="group flex h-full flex-col overflow-hidden rounded-md border border-border bg-surface transition-[box-shadow,border-color] duration-200 hover:border-brand-accent hover:shadow-xs focus-within:border-brand-accent focus-within:shadow-xs">
            <div className="relative shrink-0">
                <Link
                    href={productShow.url(String(product.id))}
                    className="k-cut relative block aspect-[4/5] overflow-hidden bg-surface/50 transition-opacity group-hover:opacity-90"
                    aria-label={product.name}
                >
                {/* Product Image with hover second-image */}
                <div className="relative group-hover:opacity-100 transition-opacity">
                    <img
                        src={imageSrc}
                        alt={product.name}
                        loading="lazy"
                        decoding="async"
                        width={500}
                        height={625}
                        className={`absolute inset-0 size-full object-contain p-4 transition-transform duration-300 ease-out ${
                            inStock ? '' : 'opacity-55 grayscale brightness-75'
                        } ${hoverImage ? 'group-hover:scale-105 transition-transform' : ''}`}
                        style={{ backgroundImage: hoverImage ? `url('${hoverImage}')` : 'none' }}
                    />

                    {/* Badge - New/Bestseller/-% */}
                    {product.badge && (
                        <span className="absolute left-2 top-2 z-[5] rounded-sm border border-brand-accent/20 bg-brand-accent/10 px-2 py-1 text-[10px] font-semibold uppercase tracking-[0.06em] text-brand-accent">
                            {product.badge}
                        </span>
                    )}

                    {/* Stock hint */}
                    {(!inStock || (inStock && stockValue > 0 && stockValue < 5)) && (
                        <span className="absolute bottom-2 left-2 z-[5] rounded-sm border border-border bg-surface/95 px-2 py-1 text-xs font-semibold text-text-primary">
                            {inStock ? `Only ${stockValue} left` : 'Out of stock'}
                        </span>
                    )}

                </div>
                </Link>
                <button
                    type="button"
                    onClick={handleWishlist}
                    aria-label={wishlisted ? 'Remove from wishlist' : 'Add to wishlist'}
                    aria-pressed={wishlisted}
                    className="absolute right-2 top-2 z-10 flex size-10 items-center justify-center rounded-md border border-border/80 bg-surface/95 text-text-muted transition-colors hover:bg-surface focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                >
                    <Heart className={`size-4 ${wishlisted ? 'fill-brand-accent' : 'text-text-muted'}`} aria-hidden="true" />
                </button>
            </div>

            <div className="flex flex-1 flex-col p-3 pt-2">
                {/* Category */}
                {product.category && (
                    <p className="text-xs font-medium text-text-muted">
                        {product.category}
                    </p>
                )}

                {/* Product name - max 2 lines */}
                <Link
                    href={productShow.url(String(product.id))}
                    className="mt-1.5 line-clamp-2 min-h-10 font-heading text-sm font-medium leading-5 text-text-primary transition-colors hover:text-brand-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                >
                    {product.name}
                </Link>

                {/* Rating + reviews */}
                {typeof product.rating === 'number' && (
                    <div className="mt-1.5 flex items-center gap-1 text-xs text-text-muted">
                        <Star className="size-3 fill-warning text-warning" aria-hidden="true" />
                        <span className="font-medium text-text-primary">{product.rating.toFixed(1)}</span>
                        {typeof product.reviews_count === 'number' && product.reviews_count > 0 && (
                            <span className="ml-1 text-xs text-text-muted">({product.reviews_count})</span>
                        )}
                    </div>
                )}

                {/* Price row */}
                <div className="mt-2 flex flex-wrap items-baseline gap-1.5">
                    <span className="font-heading text-lg font-semibold tracking-[-0.01em] text-text-primary">
                        {formatCurrency(product.price)}
                    </span>
                    {hasCompare && compareAt !== null && (
                        <span className="text-xs text-text-muted line-through">
                            {formatCurrency(compareAt)}
                        </span>
                    )}
                    {discountPercent > 0 && (
                        <span className="text-xs font-semibold text-brand-success">{discountPercent}% off</span>
                    )}
                </div>

                {/* Add to cart / Out of stock */}
                <div className="mt-auto pt-2">
                    {inStock ? (
                        <button
                            type="button"
                            onClick={handleAddToCart}
                            disabled={addState !== 'idle'}
                            aria-live="polite"
                            className="flex min-h-11 w-full items-center justify-center rounded-md bg-brand-primary px-3 text-sm font-semibold text-background transition-colors hover:bg-brand-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {addState === 'added' ? <><Check aria-hidden="true" className="mr-1.5 size-4" />Added</> : 'Add to cart'}
                        </button>
                    ) : (
                            <button type="button" disabled className="flex min-h-11 w-full cursor-not-allowed items-center justify-center rounded-md border border-border bg-transparent px-3 text-sm font-medium text-text-muted" aria-label={`${product.name} is out of stock`}>
                                Out of stock
                            </button>
                    )}
                </div>
            </div>
        </article>
    );
}

