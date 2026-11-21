import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, Check, Package } from 'lucide-react';
import { useCart } from '@/hooks/use-cart';

type Product = {
    id: number;
    name: string;
    price: number | string;
    image: string | null;
    description: string;
    category: string | null;
    stock_quantity: number;
};

export default function ProductShow({ product, default_no_image }: { product: Product; default_no_image: string }) {
    const price = Number(product.price).toLocaleString('en-IN', { style: 'currency', currency: 'INR' });
    const cart = useCart();

    return (
        <>
            <Head title={product.name} />
            <main className="min-h-screen bg-slate-50 px-5 py-12 text-slate-950 dark:bg-zinc-950 dark:text-zinc-50 sm:px-8">
                <div className="mx-auto max-w-6xl">
                    <Link href="/products" className="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 dark:text-blue-300">
                        <ArrowLeft className="size-4" /> Back to products
                    </Link>
                    <div className="mt-8 grid gap-10 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 md:grid-cols-2 md:p-8">
                        <div className="flex min-h-96 items-center justify-center overflow-hidden rounded-2xl bg-slate-100 dark:bg-zinc-800">
                            <img src={product.image || default_no_image} alt={product.name} className="size-full max-h-[32rem] object-contain p-8" />
                        </div>
                        <div className="flex flex-col justify-center">
                            {product.category && <p className="text-sm font-semibold uppercase tracking-[0.16em] text-blue-700 dark:text-blue-300">{product.category}</p>}
                            <h1 className="mt-3 text-4xl font-semibold tracking-tight">{product.name}</h1>
                            <p className="mt-5 text-3xl font-bold">{price}</p>
                            <p className="mt-6 leading-7 text-slate-600 dark:text-zinc-300">{product.description || 'Quality product, carefully selected for the collection.'}</p>
                            <div className="mt-8 flex items-center gap-3 text-sm text-emerald-700 dark:text-emerald-300">
                                <Check className="size-5" /> {product.stock_quantity > 0 ? `${product.stock_quantity} available now` : 'Currently out of stock'}
                            </div>
                            <div className="mt-8 flex flex-wrap gap-3">
                                <button type="button" onClick={() => cart.add({ ...product, price: Number(product.price) })} className="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-blue-700 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-800">
                                    <Package className="size-4" /> Continue to checkout
                                </button>
                                <Link href="/cart" className="inline-flex min-h-12 items-center justify-center rounded-lg border border-slate-300 px-6 py-3 text-sm font-semibold dark:border-zinc-700">View cart</Link>
                                <Link href="/contact" className="inline-flex min-h-12 items-center justify-center rounded-lg border border-slate-300 px-6 py-3 text-sm font-semibold dark:border-zinc-700">Need help?</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </>
    );
}
