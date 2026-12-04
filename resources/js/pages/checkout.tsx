import { formatCurrency } from '@/lib/format';
import { cart as cartRoute } from '@/routes';
import { store as storeOrder } from '@/routes/orders';
import { Head, Link, usePage, useForm } from '@inertiajs/react';
import { ArrowLeft, Truck, ShieldCheck, LockKeyhole } from 'lucide-react';
import { FormEvent, useState } from 'react';

type Product = {
    id: number;
    name: string;
    price: number | string;
    image: string | null;
    stock_quantity: number;
    quantity: number;
};

type CheckoutProps = {
    products: Product[];
    checkout_token: string;
    customer: {
        name: string | null;
        email: string | null;
    };
    addresses?: { id: number; full_name: string; phone: string; city: string; postal_code: string }[];
};

const fieldClass =
    'mt-1.5 h-10 w-full rounded-sm border border-input bg-background px-3 text-sm text-foreground outline-none transition-colors placeholder:text-muted-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring';

export default function Checkout({ products, checkout_token, customer, addresses = [] }: CheckoutProps) {
    const [selectedAddress, setSelectedAddress] = useState<{ id: number; full_name: string; phone: string; city: string; postal_code: string } | null>(null);
    const form = useForm({
        customer_name: customer.name ?? '',
        customer_email: customer.email ?? '',
        customer_phone: '',
        shipping_address: '',
        checkout_token,
        items: products.map(({ id, quantity }) => ({ product_id: id, quantity })),
    });

    const subtotal = products.reduce((sum, product) => sum + Number(product.price) * (form.data.items.find((item) => item.product_id === product.id)?.quantity ?? 1), 0);
    const shippingSettings = (usePage().props as Record<string, any>).shipping as { free_threshold?: number; fee?: number } | undefined;
    const freeDeliveryThreshold = shippingSettings?.free_threshold ?? 500;
    const shippingFee = shippingSettings?.fee ?? 49;
    const shipping = subtotal >= freeDeliveryThreshold ? 0 : shippingFee;
    const remaining = Math.max(0, freeDeliveryThreshold - subtotal);
    const hasAuth = (usePage().props as Record<string, any>)?.auth?.user;

    const submit = (event: FormEvent<HTMLFormElement>): void => {
        event.preventDefault();
        form.post(storeOrder.url());
    };

    return (
        <>
            <Head title="Checkout" />
            <main className="bg-background text-foreground">
                <div className="container-site py-8 sm:py-10">
                    <Link
                        href={cartRoute.url()}
                        className="inline-flex items-center gap-1.5 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
                    >
                        <ArrowLeft aria-hidden="true" className="size-4" /> Back to cart
                    </Link>

                    <div className="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:items-start">
                        {/* Left form column */}
                        <div className="space-y-4">
                            <form onSubmit={submit} className="rounded-sm border border-border bg-card p-5 sm:p-6">
                                <div>
                                    <p className="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.08em] text-primary">
                                        <LockKeyhole aria-hidden="true" className="size-3.5" />
                                        Secure checkout
                                    </p>
                                    <h1 className="mt-2 font-heading text-2xl font-semibold tracking-[-0.01em] text-foreground">Delivery details</h1>
                                </div>

                                {addresses.length > 0 && (
                                    <div className="mt-4">
                                        <label className="block text-sm font-medium text-foreground">
                                            Use a saved address
                                            <select
                                                value={selectedAddress?.id ?? ''}
                                                onChange={(e) => setSelectedAddress(addresses.find((a) => String(a.id) === e.target.value) ?? null)}
                                                className={fieldClass}
                                            >
                                                <option value="">Enter a new address</option>
                                                {addresses.map((address) => (
                                                    <option key={address.id} value={address.id}>
                                                        {address.full_name} · {address.city} {address.postal_code}{selectedAddress?.id === address.id ? ' (default)' : ''}
                                                    </option>
                                                ))}
                                            </select>
                                        </label>
                                    </div>
                                )}

                                <div className="mt-6 grid gap-4 sm:grid-cols-2">
                                    <label className="block text-sm font-medium text-foreground">
                                        Full name
                                        <input
                                            required
                                            autoComplete="name"
                                            value={form.data.customer_name}
                                            onChange={(e) => form.setData('customer_name', e.target.value)}
                                            className={fieldClass}
                                        />
                                    </label>
                                    <label className="block text-sm font-medium text-foreground">
                                        Email
                                        <input
                                            required
                                            type="email"
                                            autoComplete="email"
                                            value={form.data.customer_email}
                                            onChange={(e) => form.setData('customer_email', e.target.value)}
                                            className={fieldClass}
                                        />
                                    </label>
                                    <label className="block text-sm font-medium text-foreground">
                                        Phone <span className="font-normal text-muted-foreground">(optional)</span>
                                        <input
                                            autoComplete="tel"
                                            value={form.data.customer_phone}
                                            onChange={(e) => form.setData('customer_phone', e.target.value)}
                                            className={fieldClass}
                                        />
                                    </label>
                                    <label className="mt-4 block text-sm font-medium text-foreground sm:col-span-2">
                                        Delivery address
                                        <textarea
                                            rows={3}
                                            autoComplete="street-address"
                                            value={form.data.shipping_address}
                                            onChange={(e) => form.setData('shipping_address', e.target.value)}
                                            placeholder="House / flat, street, area, city, state, PIN code"
                                            className="mt-1.5 w-full rounded-sm border border-input bg-background px-3 py-2.5 text-sm text-foreground outline-none transition-colors placeholder:text-muted-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                        />
                                    </label>
                                </div>

                                <div className="mt-6 rounded-sm border border-border bg-background p-4">
                                    <p className="font-heading text-sm font-semibold text-foreground">Payment method</p>
                                    <div className="mt-3 flex items-start gap-3 rounded-sm border border-primary/30 bg-primary/5 p-3">
                                        <Truck aria-hidden="true" className="mt-0.5 size-5 shrink-0 text-primary" />
                                        <span>
                                            <span className="block text-sm font-semibold text-foreground">Cash on delivery</span>
                                            <span className="mt-0.5 block text-xs leading-5 text-muted-foreground">Pay in cash when your order arrives. This store currently accepts cash on delivery only.</span>
                                        </span>
                                    </div>
                                    {hasAuth && (
                                        <div className="mt-3 flex items-start gap-3 rounded-sm border border-border bg-card p-3">
                                            <ShieldCheck aria-hidden="true" className="mt-0.5 size-5 shrink-0 text-success" />
                                            <span>
                                                <span className="block text-sm font-semibold text-foreground">Razorpay</span>
                                                <span className="mt-0.5 block text-xs leading-5 text-muted-foreground">Pay with link sent to your email.</span>
                                            </span>
                                        </div>
                                    )}
                                </div>

                                {form.hasErrors && (
                                    <p className="mt-3 rounded-sm border border-error/20 bg-error/10 px-3 py-2 text-sm text-error">
                                        Please check the highlighted details and try again.
                                    </p>
                                )}

                                <button
                                    type="submit"
                                    disabled={form.processing}
                                    className="mt-6 inline-flex h-10 w-full items-center justify-center rounded-sm bg-primary px-5 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    {form.processing ? 'Placing order…' : `Place order · ${formatCurrency(subtotal + shipping)}`}
                                </button>
                                <p className="mt-3 flex items-center justify-center gap-1.5 text-xs text-muted-foreground">
                                    <ShieldCheck aria-hidden="true" className="size-3.5" /> Your details are only used to fulfil this order.
                                </p>
                            </form>
                        </div>

                        {/* Right order summary column */}
                        <aside aria-label="Order summary" className="rounded-sm border border-border bg-card p-5 lg:sticky lg:top-24">
                            <h2 className="font-heading text-lg font-semibold text-foreground">Order summary</h2>
                            <ul className="mt-4 space-y-3 text-sm">
                                {products.map((product) => (
                                    <li key={product.id} className="flex items-center gap-3 py-1">
                                        <img
                                            src={product.image || '/images/no_images.jpeg'}
                                            alt={product.name}
                                            className="size-12 shrink-0 rounded-sm border border-border bg-muted object-contain p-0.5"
                                        />
                                        <div className="min-w-0 flex-1">
                                            <p className="line-clamp-1 text-sm font-medium text-foreground">{product.name}</p>
                                            <p className="text-xs text-muted-foreground">Qty: {product.quantity}</p>
                                        </div>
                                        <p className="text-sm font-semibold tabular-nums text-foreground">{formatCurrency(Number(product.price) * product.quantity)}</p>
                                    </li>
                                ))}
                            </ul>

                            <dl className="mt-4 space-y-2.5 border-t border-border pt-4 text-sm">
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

                            <div className="mt-4 space-y-2 rounded-sm border border-border bg-background p-3 text-xs text-muted-foreground">
                                <p className="flex items-center gap-2"><Truck aria-hidden="true" className="size-4 shrink-0 text-primary" /> Free delivery on orders over ₹500.</p>
                                <p className="flex items-center gap-2"><ShieldCheck aria-hidden="true" className="size-4 shrink-0 text-primary" /> Easy returns within 7 days.</p>
                            </div>
                        </aside>
                    </div>
                </div>
            </main>
        </>
    );
}
