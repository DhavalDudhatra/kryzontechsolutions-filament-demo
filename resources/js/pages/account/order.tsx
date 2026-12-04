import AccountNav from '@/components/account-nav';
import OrderStatusBadge from '@/components/order-status-badge';
import { formatCurrency, formatDate } from '@/lib/format';
import { orders as accountOrders } from '@/routes/account';
import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, CheckCircle2, Clock, MapPin, Package, ReceiptText, XCircle } from 'lucide-react';

const trackingSteps = [
    { value: 'pending', label: 'Order placed', icon: Clock },
    { value: 'processing', label: 'Processing', icon: Package },
    { value: 'completed', label: 'Completed', icon: CheckCircle2 },
];

type OrderItem = {
    id: number;
    product_id: number;
    product_name: string;
    image: string | null;
    unit_price: number;
    quantity: number;
    line_subtotal: number;
};

type Order = {
    id: number;
    order_number: string;
    total_amount: number;
    status: string;
    status_label: string;
    payment_status_label: string;
    created_at: string | null;
    customer_name: string;
    customer_email: string | null;
    customer_phone: string | null;
    shipping_address: string;
    subtotal: number;
    shipping_amount: number;
    items: OrderItem[];
};

export default function AccountOrder({ order }: { order: Order }) {
    const isCancelled = order.status === 'cancelled';
    const currentStep = trackingSteps.findIndex((step) => step.value === order.status);

    return (
        <>
            <Head title={`Order ${order.order_number}`} />
            <main className="min-h-screen bg-background px-4 py-8 text-foreground sm:px-6 sm:py-10">
                <div className="mx-auto max-w-6xl space-y-6">
                    <div className="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <Link href={accountOrders.url()} className="inline-flex items-center gap-1.5 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">
                                <ArrowLeft aria-hidden="true" className="size-4" /> Back to orders
                            </Link>
                            <h1 className="mt-3 flex flex-wrap items-center gap-3 text-3xl font-semibold tracking-tight text-foreground">
                                {order.order_number}
                                <OrderStatusBadge status={order.status} label={order.status_label} />
                            </h1>
                            <p className="mt-1 text-sm text-muted-foreground">Placed {formatDate(order.created_at)} · Payment {order.payment_status_label.toLowerCase()}</p>
                        </div>
                    </div>

                    <div className="grid gap-6 md:grid-cols-[13rem_1fr]">
                        <aside className="md:sticky md:top-6">
                            <AccountNav />
                        </aside>

                        <div className="space-y-6">
                            <section aria-labelledby="order-progress-title" className="rounded-md border border-border bg-card p-5 shadow-card">
                                <h2 id="order-progress-title" className="font-semibold text-foreground">Order progress</h2>
                                {isCancelled ? (
                                    <div className="mt-4 flex items-start gap-3 rounded-md border border-error/30 bg-error/10 p-4 text-sm text-error">
                                        <XCircle aria-hidden="true" className="mt-0.5 size-5 shrink-0" />
                                        <p>This order was cancelled. Contact support if you need help with a replacement or refund.</p>
                                    </div>
                                ) : (
                                    <ol className="mt-4 grid gap-3 sm:grid-cols-3">
                                        {trackingSteps.map((step, index) => {
                                            const isComplete = index <= currentStep;
                                            const Icon = step.icon;

                                            return (
                                                <li
                                                    key={step.value}
                                                    className={`flex items-center gap-3 rounded-md border p-3 text-sm ${isComplete
                                                        ? 'border-success/30 bg-success/10 text-success'
                                                        : 'border-border bg-muted text-muted-foreground'}`}
                                                >
                                                    <Icon aria-hidden="true" className="size-5 shrink-0" />
                                                    <span className="font-medium">{step.label}</span>
                                                </li>
                                            );
                                        })}
                                    </ol>
                                )}
                            </section>

                            <div className="grid gap-4 lg:grid-cols-[1fr_22rem]">
                                <section aria-labelledby="order-items-title" className="overflow-hidden rounded-md border border-border bg-card shadow-card">
                                    <div className="flex items-center gap-2 border-b border-border px-5 py-4">
                                        <ReceiptText aria-hidden="true" className="size-4 text-primary" />
                                        <h2 id="order-items-title" className="font-semibold text-foreground">Items in this order</h2>
                                    </div>
                                    <ul className="divide-y divide-border">
                                        {order.items.map((item) => (
                                            <li key={item.id} className="flex items-center gap-4 px-5 py-4">
                                                <img
                                                    src={item.image || '/images/no_images.jpeg'}
                                                    alt={item.product_name}
                                                    className="size-16 shrink-0 rounded-md bg-muted object-contain p-1"
                                                />
                                                <div className="min-w-0 flex-1">
                                                    <p className="line-clamp-2 font-semibold text-foreground">{item.product_name}</p>
                                                    <p className="mt-1 text-sm text-muted-foreground">
                                                        {formatCurrency(item.unit_price)} × {item.quantity}
                                                    </p>
                                                </div>
                                                <p className="font-semibold tabular-nums text-foreground">{formatCurrency(item.line_subtotal)}</p>
                                            </li>
                                        ))}
                                    </ul>
                                    <dl className="space-y-2 border-t border-border px-5 py-4 text-sm">
                                        <div className="flex justify-between">
                                            <dt className="text-muted-foreground">Subtotal</dt>
                                            <dd className="tabular-nums text-foreground">{formatCurrency(order.subtotal)}</dd>
                                        </div>
                                        <div className="flex justify-between">
                                            <dt className="text-muted-foreground">Delivery</dt>
                                            <dd className="tabular-nums text-foreground">{order.shipping_amount === 0 ? 'Free' : formatCurrency(order.shipping_amount)}</dd>
                                        </div>
                                        <div className="flex justify-between border-t border-border pt-2 text-base font-bold">
                                            <dt className="text-foreground">Total</dt>
                                            <dd className="tabular-nums text-foreground">{formatCurrency(order.total_amount)}</dd>
                                        </div>
                                    </dl>
                                </section>

                                <aside className="space-y-4">
                                    <section className="rounded-md border border-border bg-card p-5 shadow-card">
                                        <div className="flex items-center gap-2">
                                            <MapPin aria-hidden="true" className="size-4 text-primary" />
                                            <h2 className="font-semibold text-foreground">Delivery address</h2>
                                        </div>
                                        <p className="mt-3 text-sm font-medium text-foreground">{order.customer_name}</p>
                                        <p className="mt-1 whitespace-pre-line text-sm leading-6 text-muted-foreground">{order.shipping_address}</p>
                                        {order.customer_phone && <p className="mt-2 text-sm text-muted-foreground">{order.customer_phone}</p>}
                                        {order.customer_email && <p className="text-sm text-muted-foreground">{order.customer_email}</p>}
                                    </section>
                                    <div className="rounded-md border border-accent/30 bg-accent/10 p-5 text-sm text-foreground">
                                        <p className="font-semibold">Need help with this order?</p>
                                        <p className="mt-1 leading-6 text-muted-foreground">Contact support with your order number and we will look into it.</p>
                                    </div>
                                </aside>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </>
    );
}