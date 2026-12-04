import { Head, Link } from '@inertiajs/react';
import { CheckCircle2, RotateCcw, ShieldCheck, ShoppingBag, Truck } from 'lucide-react';
import { formatCurrency, formatDate } from '@/lib/format';
import { home } from '@/routes';
import { orders as accountOrders } from '@/routes/account';

type OrderItem = {
    id?: number | string;
    product_name: string;
    quantity: number;
    line_subtotal: number | string;
    image?: string | null;
    unit_price?: number | string;
};

type Order = {
    order_number?: string;
    total_amount?: number | string;
    total?: number | string;
    subtotal?: number | string;
    shipping_amount?: number | string;
    shipping?: number | string;
    items?: OrderItem[];
    itemsCount?: number;
    created_at?: string | null;
    estimated_delivery_date?: string | null;
    customer_email?: string | null;
};

type OrderConfirmationProps = {
    order?: Order;
    orderId?: string;
    total?: number;
    itemsCount?: number;
};

function estimatedDelivery(order: Order | undefined): string {
    if (order?.estimated_delivery_date) {
        return order.estimated_delivery_date;
    }
    const base = order?.created_at ? new Date(order.created_at) : new Date();
    const delivery = new Date(base.getTime() + 5 * 24 * 60 * 60 * 1000);
    return delivery.toISOString();
}

export default function OrderConfirmation({ order, orderId, total, itemsCount }: OrderConfirmationProps) {
    const orderNumber = order?.order_number ?? orderId ?? '';
    const totalAmount = Number(order?.total_amount ?? order?.total ?? total ?? 0);
    const items = order?.items ?? [];
    const subtotal = Number(
        order?.subtotal ?? items.reduce((sum, item) => sum + Number(item.line_subtotal), 0),
    );
    const shipping = Number(
        order?.shipping_amount ?? order?.shipping ?? Math.max(0, totalAmount - subtotal),
    );
    const count = items.length > 0 ? items.length : (itemsCount ?? 0);
    const deliveryDate = estimatedDelivery(order);

    return (
        <>
            <Head title="Order placed">
                <meta name="description" content="Order confirmation for KryzonMart." />
            </Head>
            <main className="bg-background text-foreground">
                <div className="container-site py-8 sm:py-10">
                    <div className="mx-auto max-w-2xl space-y-4">
                        {/* Success state */}
                        <section className="k-cut rounded-sm border border-border bg-card p-6 text-center sm:p-8">
                            <span className="mx-auto flex size-12 items-center justify-center rounded-sm bg-success/10 text-success">
                                <CheckCircle2 aria-hidden="true" className="size-7" />
                            </span>
                            <h1 className="mt-4 font-heading text-2xl font-semibold tracking-[-0.01em] text-foreground">Order placed</h1>
                            {orderNumber && (
                                <p className="mt-2 text-sm font-medium text-muted-foreground">
                                    Order #{orderNumber}
                                </p>
                            )}
                            <p className="mt-3 text-sm leading-6 text-muted-foreground">
                                Thank you for your order. We&apos;ll process it soon and send you a confirmation email.
                            </p>
                            <p className="mt-3 text-sm text-muted-foreground">
                                Estimated delivery: <span className="font-medium text-foreground">{formatDate(deliveryDate)}</span>
                            </p>
                        </section>

                        {/* Order summary card */}
                        <section className="overflow-hidden rounded-sm border border-border bg-card">
                            <div className="border-b border-border px-5 py-4">
                                <h2 className="font-heading text-lg font-semibold text-foreground">Order summary</h2>
                            </div>
                            {items.length > 0 ? (
                                <ul className="divide-y divide-border">
                                    {items.map((item, index) => (
                                        <li key={item.id ?? index} className="flex items-center gap-4 px-5 py-4">
                                            <img
                                                src={item.image || '/images/no_images.jpeg'}
                                                alt={item.product_name}
                                                className="aspect-square size-16 shrink-0 rounded-sm border border-border bg-muted object-contain p-1"
                                            />
                                            <div className="min-w-0 flex-1">
                                                <p className="line-clamp-2 font-medium text-foreground">{item.product_name}</p>
                                                <p className="mt-1 text-sm text-muted-foreground">Qty: {item.quantity}</p>
                                            </div>
                                            <p className="font-semibold tabular-nums text-foreground">{formatCurrency(item.line_subtotal)}</p>
                                        </li>
                                    ))}
                                </ul>
                            ) : (
                                <div className="px-5 py-4 text-sm text-muted-foreground">
                                    {count} {count === 1 ? 'item' : 'items'} in this order.
                                </div>
                            )}
                            <dl className="space-y-2 border-t border-border px-5 py-4 text-sm">
                                <div className="flex justify-between gap-3">
                                    <dt className="text-muted-foreground">Subtotal</dt>
                                    <dd className="tabular-nums text-foreground">{formatCurrency(subtotal)}</dd>
                                </div>
                                <div className="flex justify-between gap-3">
                                    <dt className="text-muted-foreground">Shipping</dt>
                                    <dd className="tabular-nums text-foreground">{shipping === 0 ? 'Free' : formatCurrency(shipping)}</dd>
                                </div>
                                <div className="flex justify-between gap-3 border-t border-border pt-2 text-base font-semibold">
                                    <dt className="text-foreground">Total</dt>
                                    <dd className="tabular-nums text-foreground">{formatCurrency(totalAmount)}</dd>
                                </div>
                            </dl>
                        </section>

                        {/* Next steps */}
                        <div className="flex flex-col gap-3 sm:flex-row">
                            <Link
                                href={accountOrders.url()}
                                className="inline-flex h-10 flex-1 items-center justify-center gap-2 rounded-sm bg-primary px-5 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                            >
                                <Truck aria-hidden="true" className="size-4" /> Track order
                            </Link>
                            <Link
                                href={home.url()}
                                className="inline-flex h-10 flex-1 items-center justify-center gap-2 rounded-sm border border-border bg-card px-5 text-sm font-semibold text-foreground transition-colors hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                            >
                                <ShoppingBag aria-hidden="true" className="size-4" /> Continue shopping
                            </Link>
                        </div>

                        {/* Trust notes */}
                        <div className="flex flex-wrap items-center justify-center gap-4 rounded-sm border border-border bg-card px-4 py-3 text-xs text-muted-foreground">
                            <span className="inline-flex items-center gap-1.5">
                                <ShieldCheck aria-hidden="true" className="size-4 text-success" /> Secure payment
                            </span>
                            <span className="inline-flex items-center gap-1.5">
                                <RotateCcw aria-hidden="true" className="size-4 text-success" /> Easy returns
                            </span>
                        </div>
                    </div>
                </div>
            </main>
        </>
    );
}
