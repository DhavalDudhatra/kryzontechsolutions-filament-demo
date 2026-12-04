import AccountNav from '@/components/account-nav';
import ProductCard, { type Product } from '@/components/product-card';
import { Head, Link, router } from '@inertiajs/react';
import { Heart } from 'lucide-react';
import { useCart } from '@/hooks/use-cart';

type WishlistItem = {
    id: number;
    name: string;
    price: number | string;
    image: string | null;
    description: string;
    category: string | null;
    stock_quantity: number;
    wishlist_item_id: number;
};

interface Props {
    items?: WishlistItem[];
    default_no_image: string;
}

export default function AccountWishlist({ items, default_no_image }: Props) {
    const safeItems = Array.isArray(items) ? items : [];
    const cart = useCart();

    const remove = (productId: number) => {
        router.delete(`/wishlist/${productId}`);
    };

    const products: Product[] = safeItems.map((item) => ({
        id: item.id,
        name: item.name,
        price: item.price,
        image: item.image || default_no_image,
        category: item.category,
        stock_quantity: item.stock_quantity,
        in_stock: item.stock_quantity > 0,
        wishlisted: true,
    }));

    return (
        <>
            <Head title="Wishlist" />
            <main className="min-h-screen bg-background px-4 py-8 text-foreground sm:px-6 sm:py-10">
                <div className="mx-auto max-w-6xl space-y-6">
                    <div>
                        <p className="text-xs font-semibold uppercase tracking-[0.18em] text-muted-foreground">My account</p>
                        <h1 className="mt-1 text-3xl font-semibold tracking-tight text-foreground">Wishlist</h1>
                        <p className="mt-1 text-sm text-muted-foreground">
                            {safeItems.length > 0 ? `${safeItems.length} saved item${safeItems.length === 1 ? '' : 's'}.` : 'Products you save will appear here.'}
                        </p>
                    </div>

                    <div className="grid gap-6 md:grid-cols-[13rem_1fr]">
                        <aside className="md:sticky md:top-6">
                            <AccountNav />
                        </aside>

                        <div className="space-y-6">
                            {safeItems.length === 0 ? (
                                <div className="flex flex-col items-center rounded-md border border-dashed border-border bg-card px-6 py-16 text-center">
                                    <Heart aria-hidden="true" className="size-10 text-muted-foreground" />
                                    <h2 className="mt-4 font-semibold text-foreground">Your wishlist is empty</h2>
                                    <p className="mt-1 max-w-sm text-sm text-muted-foreground">Save products you love and come back to them later.</p>
                                    <Link href="/products" className="mt-6 rounded-md bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                                        Browse products
                                    </Link>
                                </div>
                            ) : (
                                <div className="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4">
                                    {products.map((product) => (
                                        <ProductCard
                                            key={product.id}
                                            product={product}
                                            onWishlistToggle={remove}
                                        />
                                    ))}
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </main>
        </>
    );
}