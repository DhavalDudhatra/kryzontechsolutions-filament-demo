import { useState } from 'react';
import { Link } from '@inertiajs/react';
import { Bell, Heart, Star } from 'lucide-react';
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
};

export type ProductCardProps = {
    product: Product;
    onAddToCart?: (productId: number) => void;
    onWishlistToggle?: (productId: number) => void;
    wishlistUrl?: string;
};

type AddState = 'idle' | 'loading' | 'added';

export default function ProductCard({ product, onAddToCart, onWishlistToggle }: ProductCardProps) {
    const { add } = useCart();
    const [addState, setAddState] = useState<AddState>('idle');
    const [wishlisted, setWishlisted] = useState<boolean>(Boolean(product.wishlisted));

    const stockValue = product.stock_quantity ?? product.stock ?? 0;
    const inStock = product.in_stock === undefined ? stockValue > 0 : Boolean(product.in_stock);
    const compareAt = product.compare_at_price != null ? Number(product.compare_at_price) : null;
    const priceNumber = Number(product.price);
    const hasCompare = compareAt !== null && compareAt > priceNumber;
    const discountPercent = hasCompare && compareAt ? Math.round((1 - priceNumber / compareAt) * 100) : 0;

    const handleAddToCart = () => {
        if (!inStock || addState === 'loading') return;

        if (onAddToCart) {
            onAddToCart(product.id);
            setAddState('added');
            window.setTimeout(() => setAddState('idle'), 1600);
            return;
        }

        setAddState('loading');
        window.setTimeout(() => {
            add({
                id: product.id,
                name: product.name,
                price: priceNumber,
                image: product.image,
                stock_quantity: stockValue > 0 ? stockValue : 1,
            });
            setAddState('added');
            window.setTimeout(() => setAddState('idle'), 1600);
        }, 250);
    };

    const handleWishlist = (event: React.MouseEvent<HTMLButtonElement>) => {
        event.preventDefault();
        event.stopPropagation();
        setWishlisted((current) => !current);
        onWishlistToggle?.(product.id);
    };

    const imageSrc = product.image || '/no-images.jpeg';

    return (
        <article className="group flex h-full flex-col overflow-hidden rounded-sm border border-border bg-card transition-[box-shadow,border-color] duration-200 hover:border-[#CEC5B9] hover:shadow-card-hover focus-within:border-[#CEC5B9] focus-within:shadow-card-hover">
            <Link
                href={productShow.url(String(product.id))}
                className="k-cut relative block aspect-[4/5] shrink-0 overflow-hidden bg-muted"
                aria-label={product.name}
            >
                <img
                    src={imageSrc}
                    alt={product.name}
                    loading="lazy"
                    decoding="async"
                    width={500}
                    height={625}
                    className={`size-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.02] ${inStock ? '' : 'opacity-55 grayscale'}`}
                />

                {product.badge && (
                    <span className="absolute left-2 top-2 z-[4] rounded-sm border border-primary/20 bg-card/95 px-2 py-1 text-[10px] font-semibold uppercase tracking-[0.06em] text-primary">
                        {product.badge}
                    </span>
                )}

                <button
                    type="button"
                    onClick={handleWishlist}
                    aria-label={wishlisted ? 'Remove from wishlist' : 'Add to wishlist'}
                    aria-pressed={wishlisted}
                    className="absolute top-2 left-2 z-[4] flex size-8 items-center justify-center rounded-sm border border-border/80 bg-card/95 text-foreground transition-colors hover:bg-card focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                    style={product.badge ? { top: '2.75rem' } : undefined}
                >
                    <Heart
                        className={`size-4 ${wishlisted ? 'fill-error text-error' : 'text-muted-foreground'}`}
                        aria-hidden="true"
                    />
                </button>

                {!inStock && (
                    <span className="absolute bottom-2 left-2 z-[4] rounded-sm border border-border bg-card/95 px-2 py-1 text-[11px] font-semibold text-muted-foreground">
                        Out of stock
                    </span>
                )}
            </Link>

            <div className="flex flex-1 flex-col p-3">
                {product.category && (
                    <p className="text-[11px] font-semibold uppercase tracking-[0.06em] text-muted-foreground">
                        {product.category}
                    </p>
                )}

                <Link
                    href={productShow.url(String(product.id))}
                    className="mt-1 line-clamp-2 font-heading text-[16px] font-medium leading-[1.35] tracking-[-0.01em] text-foreground transition-colors hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                >
                    {product.name}
                </Link>

                {typeof product.rating === 'number' && (
                    <div className="mt-2 flex items-center gap-1 text-xs text-muted-foreground">
                        <Star className="size-3.5 fill-warning text-warning" aria-hidden="true" />
                        <span className="font-semibold text-foreground">{product.rating.toFixed(1)}</span>
                        {typeof product.reviews_count === 'number' && product.reviews_count > 0 && (
                            <span>({product.reviews_count})</span>
                        )}
                    </div>
                )}

                <div className="mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-1">
                    <span className="font-heading text-lg font-semibold tracking-[-0.01em] text-foreground">
                        {formatCurrency(product.price)}
                    </span>
                    {hasCompare && compareAt !== null && (
                        <span className="text-[13px] text-muted-foreground line-through">
                            {formatCurrency(compareAt)}
                        </span>
                    )}
                    {discountPercent > 0 && (
                        <span className="text-[13px] font-semibold text-primary">{discountPercent}% off</span>
                    )}
                </div>

                <div className="mt-auto pt-3">
                    {inStock ? (
                        <button
                            type="button"
                            onClick={handleAddToCart}
                            disabled={addState !== 'idle'}
                            className="flex h-9 w-full items-center justify-center rounded-sm bg-primary px-3 text-sm font-semibold text-primary-foreground transition-colors hover:bg-[#344D44] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {addState === 'idle' && 'Add to cart'}
                            {addState === 'loading' && 'Adding…'}
                            {addState === 'added' && 'Added'}
                        </button>
                    ) : (
                        <button
                            type="button"
                            className="flex h-9 w-full items-center justify-center gap-2 rounded-sm border border-border bg-transparent px-3 text-sm font-semibold text-foreground transition-colors hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                        >
                            <Bell className="size-4" aria-hidden="true" />
                            Notify me
                        </button>
                    )}
                </div>
            </div>
        </article>
    );
}

export { ProductCard };
