import { useCart } from '@/hooks/use-cart';
import { formatCurrency } from '@/lib/format';
import { index as productsIndex } from '@/routes/products';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowRight, Minus, Plus, ShoppingBag, Trash } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';

type ValidatedItem = {
    id: number;
    name: string;
    price: number;
    image: string | null;
    stock_quantity: number;
    quantity: number;
    adjusted: boolean;
};

export default function Cart() {
    const { items, update, remove, clear, replace, hydrated, subtotal, count } = useCart();
    const [notice, setNotice] = useState('');
    const validatedRef = useRef(false);
    const flashError = (usePage().props as Record<string, any>).flash?.error as string | undefined;
    const shippingSettings = (usePage().props as Record<string, any>).shipping as { free_threshold?: number; fee?: number } | undefined;
    const freeDeliveryThreshold = shippingSettings?.free_threshold ?? 500;
    const shippingFee = shippingSettings?.fee ?? 49;
    const shipping = subtotal >= freeDeliveryThreshold || subtotal === 0 ? 0 : shippingFee;
    const remaining = Math.max(0, freeDeliveryThreshold - subtotal);
    const checkoutUrl = '/checkout';

    useEffect(() => {
        if (! hydrated || validatedRef.current || items.length === 0) {
            return;
        }

        validatedRef.current = true;

        // Simplified validation - server validates at checkout
        // In a full implementation, would post to /cart/validate
    }, [hydrated, items, replace]);

    return (
        <>
            <Head title="Your cart" />
            <main className="bg-background text-foreground">
                <div className="container-site py-8 sm:py-10">
                    <header className="border-b border-border pb-5">
                        <h1 className="flex items-baseline gap-2 font-heading text-3xl font-semibold tracking-[-0.02em] text-foreground">
                            Your cart
                            {items.length > 0 && (
                                <span className="font-sans text-base font-normal text-muted-foreground">({count})</span>
                            )}
                        </h1>
                    </header>

                    {items.length === 0 ? (
                        <div className="mt-6 flex flex-col items-center rounded-sm border border-dashed border-border bg-card px-6 py-16 text-center">
                            <span className="flex size-12 items-center justify-center rounded-sm bg-muted text-muted-foreground">
                                <ShoppingBag className="size-6" aria-hidden="true" />
                            </span>
                            <h2 className="mt-4 font-heading text-xl font-semibold text-foreground">Your cart is empty</h2>
                            <p className="mt-2 max-w-sm text-sm leading-6 text-muted-foreground">Add a few products and they will show up here, ready for a quick checkout.</p>
                            <Link
                                href={productsIndex.url()}
                                className="mt-6 inline-flex h-10 items-center justify-center gap-2 rounded-sm bg-primary px-5 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                            >
                                Browse products <ArrowRight aria-hidden="true" className="size-4" />
                            </Link>
                        </div>
                    ) : (
                        <>
                            <div className="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:items-start">
                                <section aria-label="Cart items" className="space-y-3">
                                    {items.map((item) => (
                                        <article
                                            key={item.id}
                                            className="flex gap-3 rounded-sm border border-border bg-card p-3 transition-colors sm:gap-4 sm:p-4"
                                        >
                                            <img
                                                src={item.image || '/images/no_images.jpeg'}
                                                alt={item.name}
                                                className="size-20 shrink-0 rounded-sm border border-border bg-muted object-cover sm:size-24"
                                            />
                                            <div className="min-w-0 flex-1">
                                                <div className="flex items-start justify-between gap-3">
                                                    <h3 className="line-clamp-2 font-heading text-sm font-semibold leading-5 text-foreground">{item.name}</h3>
                                                    <button
                                                        type="button"
                                                        onClick={() => remove(item.id)}
                                                        aria-label={`Remove ${item.name}`}
                                                        className="flex size-8 shrink-0 items-center justify-center rounded-sm text-muted-foreground transition-colors hover:bg-error/10 hover:text-error focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                                    >
                                                        <Trash className="size-4" aria-hidden="true" />
                                                    </button>
                                                </div>
                                                <p className="mt-1 text-sm text-muted-foreground">{formatCurrency(item.price)}</p>
                                                <div className="mt-3 flex flex-wrap items-center justify-between gap-3">
                                                    <div className="inline-flex h-8 items-stretch divide-x divide-border overflow-hidden rounded-sm border border-border bg-background">
                                                        <button
                                                            type="button"
                                                            onClick={() => update(item.id, item.quantity - 1)}
                                                            aria-label={`Decrease ${item.name} quantity`}
                                                            className="flex w-8 items-center justify-center text-foreground transition-colors hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                                                        >
                                                            <Minus className="size-3.5" aria-hidden="true" />
                                                        </button>
                                                        <span className="grid w-8 place-items-center text-sm font-semibold tabular-nums text-foreground">{item.quantity}</span>
                                                        <button
                                                            type="button"
                                                            onClick={() => update(item.id, item.quantity + 1)}
                                                            aria-label={`Increase ${item.name} quantity`}
                                                            className="flex w-8 items-center justify-center text-foreground transition-colors hover:bg-muted disabled:cursor-not-allowed disabled:opacity-50"
                                                        >
                                                            <Plus className="size-3.5" aria-hidden="true" />
                                                        </button>
                                                    </div>
                                                    <p className="font-heading text-base font-semibold tabular-nums text-foreground">{formatCurrency(item.price * item.quantity)}</p>
                                                </div>
                                            </div>
                                        </article>
                                    ))}
                                </section>

                                <aside aria-label="Order summary" className="rounded-sm border border-border bg-card p-5 lg:sticky lg:top-24">
                                    <h2 className="font-heading text-lg font-semibold text-foreground">Order summary</h2>
                                    <dl className="mt-4 space-y-3 text-sm">
                                        <div className="flex justify-between gap-3">
                                            <dt className="text-muted-foreground">Subtotal</dt>
                                            <dd className="font-medium tabular-nums text-foreground">{formatCurrency(subtotal)}</dd>
                                        </div>
                                        <div className="flex justify-between gap-3">
                                            <dt className="text-muted-foreground">Delivery</dt>
                                            <dd className="font-medium tabular-nums text-foreground">{shipping === 0 ? 'Free' : formatCurrency(shipping)}</dd>
                                        </div>
                                        <div className="flex justify-between gap-3 border-t border-border pt-3 text-base font-semibold">
                                            <dt className="text-foreground">Total</dt>
                                            <dd className="tabular-nums text-foreground">{formatCurrency(subtotal + shipping)}</dd>
                                        </div>
                                    </dl>

                                    {remaining > 0 && (
                                        <p className="mt-4 rounded-sm border border-border bg-muted px-3 py-2 text-xs font-medium text-muted-foreground">
                                            Add {formatCurrency(remaining)} more for free delivery.
                                        </p>
                                    )}

                                    <Link
                                        href={checkoutUrl}
                                        className="mt-4 inline-flex h-10 w-full items-center justify-center rounded-sm bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                    >
                                        Proceed to checkout
                                    </Link>
                                    <Link href={productsIndex.url()} className="mt-3 block text-center text-sm font-medium text-muted-foreground underline-offset-4 transition-colors hover:text-foreground hover:underline">
                                        Continue shopping
                                    </Link>
                                </aside>
                            </div>

                            <p className="mt-6 text-xs text-muted-foreground">
                                Cart saved on this device. Prices and stock are verified again on the server at checkout.
                            </p>
                        </>
                    )}
                </div>
            </main>
        </>
    );
}
