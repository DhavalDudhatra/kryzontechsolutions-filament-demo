import { useCart } from '@/hooks/use-cart';
import { Plus, Heart, Star, Tag } from 'lucide-react';

type ProductCardProps = {
    product: {
        id: number;
        name: string;
        price: number;
        oldPrice?: number;
        discount?: number;
        image: string | null;
        category: string;
        stock_quantity: number;
        rating?: number;
        review_count?: number;
    };
    wishlistCount?: (productId: number) => number;
    onAddToCart: (product: any) => void;
};

export default function ProductCardCompact({
    product,
    wishlistCount,
    onAddToCart,
}: ProductCardProps) {
    const inWishlist = wishlistCount ? wishlistCount(product.id) > 0 : false;
    const discount = product.discount ?? 0;
    const oldPriceDisplay = product.oldPrice ? `Rs ${product.oldPrice}` : null;
    const priceDisplay = `Rs ${product.price}`;
    const ratingDisplay = product.rating
        ? Array.from({ length: Math.round(product.rating) }, (_, i) => (
            <Star key={i} className="size-3.5 text-warning" />
        ))
        : (
            <Star size={3.5} className="size-3.5 text-slate-300" aria-hidden="true" />
        );
    const reviewDisplay = product.review_count
        ? `${product.review_count} ${product.review_count === 1 ? 'review' : 'reviews'}`
        : '';

    return (
        <article className="group rounded-xl border border-slate-200 bg-white overflow-hidden transition duration-200 dark:border-zinc-800 dark:bg-zinc-900">
            {/* Image with ratio 4:5 */}
            <div className="aspect-[4/5] bg-slate-100 dark:bg-zinc-800 overflow-hidden">
                <img
                    src={product.image || '/default-product-image.svg'}
                    alt={product.name}
                    loading="lazy"
                    decoding="async"
                    className="size-full object-cover w-full h-full transition duration-300 group-hover:scale-[1.03]"
                />
                {/* Badge - only when real (Sale, New, Low stock) */}
                {product.oldPrice && (
                    <div className="absolute top-2 left-2 flex gap-2">
                        {product.discount && (
                            <span className="flex items-center gap-1 px-2 py-1 text-xs font-semibold bg-surface-muted text-slate-950 rounded">
                                {product.discount}% off
                            </span>
                        )}
                        {product.stock_quantity <= 3 && (
                            <span className="flex items-center gap-1 px-2 py-1 text-xs font-semibold bg-danger/10 text-white rounded">
                                Only {product.stock_quantity} left
                            </span>
                        )}
                    </div>
                )}

                {/* New badge */}
                {product.discount && (
                    <span className="absolute top-2 right-2 flex items-center gap-1 px-2 py-1 text-xs font-semibold bg-success/10 text-white rounded">
                        New
                    </span>
                )}
            </div>

            {/* Product details */}
            <div className="p-3 flex flex-col flex-1">
                {/* Name (2 lines max) */}
                <p className="line-clamp-2 text-sm font-medium text-slate-800 dark:text-zinc-100 truncate mb-1">
                    {product.name}
                </p>

                {/* Price + Old price */}
                <div className="flex items-baseline gap-2 mb-2">
                    {product.oldPrice && (
                        <p className="text-xs line-through text-slate-500 dark:text-zinc-400">
                            {oldPriceDisplay}
                        </p>
                    )}
                    <p className="font-bold tabular-nums text-lg text-slate-900 dark:text-zinc-100">
                        {priceDisplay}
                    </p>
                </div>

                {/* Rating + Reviews */}
                <div className="flex items-center gap-1 mb-3">
                    {ratingDisplay}
                    <span className="text-xs text-slate-500 dark:text-zinc-400">
                        {reviewDisplay}
                    </span>
                </div>

                {/* Wishlist icon */}
                <button
                    type="button"
                    onClick={(e) => {
                        e.stopPropagation();
                        // Toggle wishlist logic would go here
                    }}
                    className="mt-auto p-1 rounded-lg transition-colors duration-150 ${
                        inWishlist ? 'bg-surface-muted text-warning' : 'text-slate-300 hover:bg-slate-100'
                    } size-4 flex items-center justify-center"
                    aria-label="Toggle wishlist"
                >
                    <Heart aria-hidden="true" className="size-4" />
                </button>

                {/* Add to cart button */}
                <button
                    type="button"
                    onClick={() => onAddToCart(product)}
                    className="mt-2 w-full rounded-lg bg-accent py-2 text-sm font-bold text-slate-950 transition hover:bg-accent/90 disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled={product.stock_quantity === 0}
                >
                    {product.stock_quantity === 0 ? 'Out of stock' : 'Add to cart'}
                </button>
            </div>
        </article>
    );
}