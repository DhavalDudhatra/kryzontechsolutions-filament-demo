import { useCart } from '@/hooks/use-cart';
import { formatCurrency } from '@/lib/format';
import { index as productsIndex, show as productShow } from '@/routes/products';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowRight, ImageOff, PackageOpen, RotateCcw, ShieldCheck, ShoppingCart, Truck } from 'lucide-react';

type Product = {
    id: number;
    name: string;
    price: number | string;
    image: string | null;
    description: string;
    category: string | null;
    stock_quantity: number;
};

type Category = {
    id: number;
    name: string;
    image: string | null;
    products_count: number;
};

interface Props {
    products?: Product[];
    categories?: Category[];
    default_no_image: string;
}

function ProductImage({ product, fallback, className, loading = 'lazy' }: { product: Product; fallback: string; className: string; loading?: 'eager' | 'lazy' }) {
    return (
        <img
            src={product.image || fallback}
            alt={product.name}
            loading={loading}
            fetchPriority={loading === 'eager' ? 'high' : 'auto'}
            decoding="async"
            onError={(event) => {
                const image = event.currentTarget;

                if (image.dataset.fallback !== 'true') {
                    image.dataset.fallback = 'true';
                    image.src = fallback;
                } else {
                    image.style.visibility = 'hidden';
                }
            }}
            className={className}
        />
    );
}

export default function Home({ products, categories, default_no_image }: Props) {
    const safeProducts = Array.isArray(products) ? products : [];
    const safeCategories = Array.isArray(categories) ? categories : [];
    const latestProduct = safeProducts[0];
    const browseProducts = safeProducts.slice(latestProduct ? 1 : 0);
    const cart = useCart();
    const { shipping } = usePage<{ shipping?: { free_threshold: number; fee: number } }>().props;
    const freeDeliveryThreshold = Number(shipping?.free_threshold ?? 500);

    return (
        <>
            <Head title="Home">
                <meta name="description" content="Shop KryzonMart for everyday products, clear prices, secure payments and dependable delivery across India." />
            </Head>
            <main className="km-storefront overflow-hidden bg-white text-slate-950 dark:bg-zinc-950 dark:text-zinc-50">
                <section className="km-home-hero border-b border-[#e8e4da] bg-[#f6f4ee] dark:border-zinc-800 dark:bg-zinc-900">
                    <div className={`mx-auto grid max-w-7xl items-center gap-6 px-4 py-6 sm:px-6 sm:py-8 lg:gap-12 lg:px-8 lg:py-10 ${latestProduct ? 'lg:grid-cols-[1fr_0.82fr]' : ''}`}>
                        <div className="km-home-copy max-w-xl">
                            <p className="text-xs font-semibold uppercase tracking-[0.16em] text-primary dark:text-accent">KryzonMart · everyday shopping</p>
                            <h1 className="mt-3 text-[2.5rem] font-bold leading-[1.02] tracking-[-0.05em] text-slate-950 sm:text-5xl lg:text-[3.5rem] dark:text-white">
                                Good finds,
                                <span className="block text-primary dark:text-accent">for every day.</span>
                            </h1>
                            <p className="mt-3 max-w-lg text-base leading-7 text-slate-600 dark:text-zinc-300">
                                Fashion, food, home and tech in one easy place. Browse useful things, see clear prices and shop at your pace.
                            </p>
                            <Link href={productsIndex.url()} className="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-primary px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                Browse all products <ArrowRight aria-hidden="true" className="size-4" />
                            </Link>
                        </div>

                        {latestProduct && (
                            <Link href={productShow.url(String(latestProduct.id))} className="km-home-feature group mx-auto grid w-full max-w-lg grid-cols-[1fr_1fr] items-center overflow-hidden rounded-lg border border-[#e7e2d7] bg-white shadow-sm transition hover:shadow-md dark:border-zinc-700 dark:bg-zinc-950">
                                <div className="relative flex aspect-square items-center justify-center overflow-hidden bg-[#eeece4] dark:bg-zinc-800">
                                    <ProductImage product={latestProduct} fallback={default_no_image} loading="eager" className="size-full object-contain p-4 transition-transform duration-500 group-hover:scale-[1.03] sm:p-6" />
                                    <span className="absolute left-3 top-3 rounded-sm bg-white/90 px-2 py-1 text-xs font-semibold text-primary shadow-sm dark:bg-zinc-950/90 dark:text-accent">Just added</span>
                                </div>
                                <div className="min-w-0 p-3 sm:p-5">
                                    {latestProduct.category && <p className="text-xs font-semibold uppercase tracking-[0.1em] text-slate-500 dark:text-zinc-400">{latestProduct.category}</p>}
                                    <p className="mt-2 line-clamp-3 text-base font-semibold leading-6 text-slate-900 group-hover:text-primary sm:text-lg dark:text-white">{latestProduct.name}</p>
                                    <p className="mt-3 text-lg font-bold tabular-nums text-slate-950 dark:text-white">{formatCurrency(latestProduct.price)}</p>
                                    <span className="mt-4 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-primary dark:text-accent">See product <ArrowRight aria-hidden="true" className="size-4 transition-transform group-hover:translate-x-1" /></span>
                                </div>
                            </Link>
                        )}
                    </div>
                </section>

                {safeCategories.length > 0 && (
                    <section id="shop-categories" aria-labelledby="categories-title" className="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-9 lg:px-8">
                        <div className="mb-4 flex items-end justify-between gap-3">
                            <div>
                                <p className="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500 dark:text-zinc-400">Find your aisle</p>
                                <h2 id="categories-title" className="mt-1 text-xl font-bold tracking-tight sm:text-2xl">Shop by category</h2>
                            </div>
                            <Link href={productsIndex.url()} className="inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-primary hover:underline dark:text-accent">
                                View all <ArrowRight aria-hidden="true" className="size-4" />
                            </Link>
                        </div>
                        <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-6">
                            {safeCategories.map((category) => (
                                <Link
                                    key={category.id}
                                    href={productsIndex.url({ query: { category: category.id } })}
                                    className="group min-w-0 overflow-hidden rounded-md border border-slate-200 bg-white transition duration-200 hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary dark:border-zinc-800 dark:bg-zinc-900"
                                >
                                    <div className="aspect-[4/3] overflow-hidden bg-slate-100 dark:bg-zinc-800">
                                        {category.image ? (
                                            <img src={category.image} alt="" loading="lazy" decoding="async" className="size-full object-cover transition-transform duration-300 group-hover:scale-[1.04]" />
                                        ) : (
                                            <div className="flex size-full items-center justify-center text-slate-400 dark:text-zinc-600"><ImageOff className="size-6" aria-hidden="true" /></div>
                                        )}
                                    </div>
                                    <div className="p-3">
                                        <p className="truncate text-sm font-semibold">{category.name}</p>
                                        <p className="mt-0.5 text-xs text-slate-500 dark:text-zinc-400">{category.products_count} item{category.products_count === 1 ? '' : 's'}</p>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </section>
                )}

                <section aria-labelledby="discover-title" className="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
                    <div className="mb-4 flex items-end justify-between gap-3">
                        <div>
                            <p className="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500 dark:text-zinc-400">Take a look around</p>
                            <h2 id="discover-title" className="mt-1 text-xl font-bold tracking-tight sm:text-2xl">More to discover</h2>
                        </div>
                        <Link href={productsIndex.url()} className="inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-primary hover:underline dark:text-accent">
                            All products <ArrowRight aria-hidden="true" className="size-4" />
                        </Link>
                    </div>

                    {browseProducts.length === 0 ? (
                        <div className="flex flex-col items-center rounded-lg border border-dashed border-slate-300 bg-white px-6 py-12 text-center dark:border-zinc-700 dark:bg-zinc-900">
                            <PackageOpen aria-hidden="true" className="size-8 text-slate-300 dark:text-zinc-600" />
                            <h3 className="mt-3 font-semibold">More products are on the way</h3>
                            <p className="mt-1 max-w-sm text-sm text-slate-500 dark:text-zinc-400">Browse the categories to see what is available today.</p>
                        </div>
                    ) : (
                        <div className="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                            {browseProducts.map((product) => (
                                <article key={product.id} className="group flex min-w-0 flex-col overflow-hidden rounded-md border border-slate-200 bg-white transition duration-200 hover:border-slate-300 hover:shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                                    <Link href={productShow.url(String(product.id))} className="relative flex aspect-square items-center justify-center overflow-hidden bg-slate-50 dark:bg-zinc-800">
                                        <ProductImage product={product} fallback={default_no_image} className={`size-full object-contain p-3 transition-transform duration-300 group-hover:scale-[1.03] ${product.stock_quantity === 0 ? 'opacity-55 grayscale' : ''}`} />
                                        {product.stock_quantity === 0 && <span className="absolute bottom-2 left-2 rounded-sm bg-white/95 px-2 py-1 text-xs font-semibold text-slate-700 dark:bg-zinc-950 dark:text-zinc-200">Out of stock</span>}
                                    </Link>
                                    <div className="flex flex-1 flex-col p-3">
                                        {product.category && <p className="truncate text-xs font-medium text-slate-500 dark:text-zinc-400">{product.category}</p>}
                                        <Link href={productShow.url(String(product.id))} className="mt-1 line-clamp-2 min-h-10 text-sm font-semibold leading-5 text-slate-900 hover:text-primary dark:text-white dark:hover:text-accent">
                                            {product.name}
                                        </Link>
                                        <p className="mt-1.5 text-base font-bold tabular-nums">{formatCurrency(product.price)}</p>
                                        <button
                                            type="button"
                                            disabled={product.stock_quantity === 0}
                                            onClick={() => cart.add({ id: product.id, name: product.name, price: Number(product.price), image: product.image, stock_quantity: product.stock_quantity })}
                                            className="mt-3 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-md border border-primary px-3 text-sm font-semibold text-primary transition hover:bg-primary hover:text-white disabled:cursor-not-allowed disabled:border-slate-300 disabled:text-slate-400 dark:border-zinc-600 dark:text-zinc-100 dark:hover:bg-primary dark:disabled:text-zinc-500"
                                        >
                                            <ShoppingCart aria-hidden="true" className="size-4" />
                                            {product.stock_quantity === 0 ? 'Unavailable' : 'Add to cart'}
                                        </button>
                                    </div>
                                </article>
                            ))}
                        </div>
                    )}
                </section>

                <section aria-label="Shopping benefits" className="border-y border-slate-200 bg-[#f8f8f5] dark:border-zinc-800 dark:bg-zinc-900">
                    <div className="mx-auto grid max-w-7xl gap-4 px-4 py-5 sm:grid-cols-3 sm:px-6 lg:px-8">
                        {[
                            { icon: Truck, title: 'Delivery made clear', copy: `Free over ${formatCurrency(freeDeliveryThreshold)}` },
                            { icon: RotateCcw, title: 'Easy returns', copy: '7-day return window' },
                            { icon: ShieldCheck, title: 'Secure checkout', copy: 'Protected payment details' },
                        ].map(({ icon: Icon, title, copy }) => (
                            <div key={title} className="flex items-center gap-3">
                                <span className="flex size-10 shrink-0 items-center justify-center rounded-md bg-white text-primary shadow-sm dark:bg-zinc-800 dark:text-accent"><Icon aria-hidden="true" className="size-5" /></span>
                                <div>
                                    <p className="text-sm font-semibold">{title}</p>
                                    <p className="mt-0.5 text-sm text-slate-600 dark:text-zinc-400">{copy}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </section>
            </main>
        </>
    );
}
