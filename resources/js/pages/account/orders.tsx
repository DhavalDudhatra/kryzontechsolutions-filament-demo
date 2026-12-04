import AccountNav from '@/components/account-nav';
import OrderStatusBadge from '@/components/order-status-badge';
import { formatCurrency, formatDate } from '@/lib/format';
import { show as orderShow } from '@/routes/account/orders';
import { index as productsIndex } from '@/routes/products';
import { Head, Link } from '@inertiajs/react';
import { ArrowRight, PackageOpen } from 'lucide-react';

type Order = {
    id: number;
    order_number: string;
    total_amount: number;
    status: string;
    status_label: string;
    payment_status_label: string;
    items_count: number;
    created_at: string | null;
};

type PaginatedOrders = {
    data: Order[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    links: { url: string | null; label: string; active: boolean }[];
};

export default function AccountOrders({ orders }: { orders: PaginatedOrders }) {
    return (
        <>
            <Head title="My orders" />
            <main className="min-h-screen bg-background px-4 py-8 text-foreground sm:px-6 sm:py-10">
                <div className="mx-auto max-w-6xl space-y-6">
                    <div>
                        <p className="text-xs font-semibold uppercase tracking-[0.18em] text-muted-foreground">My account</p>
                        <h1 className="mt-1 text-3xl font-semibold tracking-tight text-foreground">Your orders</h1>
                        <p className="mt-1 text-sm text-muted-foreground">
                            {orders.total > 0
                                ? `Showing ${orders.from ?? 0}–${orders.to ?? 0} of ${orders.total} orders.`
                                : 'Orders you place will appear here.'}
                        </p>
                    </div>

                    <div className="grid gap-6 md:grid-cols-[13rem_1fr]">
                        <aside className="md:sticky md:top-6">
                            <AccountNav />
                        </aside>

                        <div className="space-y-6">
                            {orders.data.length === 0 ? (
                                <div className="flex flex-col items-center rounded-md border border-dashed border-border bg-card px-6 py-16 text-center">
                                    <PackageOpen aria-hidden="true" className="size-10 text-muted-foreground" />
                                    <h2 className="mt-4 font-semibold text-foreground">No orders yet</h2>
                                    <p className="mt-1 max-w-sm text-sm text-muted-foreground">When you place an order, its status and delivery details will live here.</p>
                                    <Link href={productsIndex.url()} className="mt-6 rounded-md bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                                        Browse products
                                    </Link>
                                </div>
                            ) : (
                                <div className="space-y-3">
                                    {orders.data.map((order, index) => (
                                        <Link
                                            key={order.id}
                                            href={orderShow.url(order.id)}
                                            className="animate-in fade-in slide-in-from-bottom-2 block rounded-md border border-border bg-card p-5 shadow-card transition duration-500 hover:border-accent hover:shadow-card-hover"
                                            style={{ animationDelay: `${index * 50}ms` }}
                                        >
                                            <div className="flex flex-wrap items-start justify-between gap-3">
                                                <div>
                                                    <div className="flex flex-wrap items-center gap-2">
                                                        <p className="font-semibold text-foreground">{order.order_number}</p>
                                                        <OrderStatusBadge status={order.status} label={order.status_label} />
                                                    </div>
                                                    <p className="mt-1 text-xs text-muted-foreground">
                                                        Placed {formatDate(order.created_at)} · {order.items_count} item{order.items_count === 1 ? '' : 's'} · {order.payment_status_label}
                                                    </p>
                                                </div>
                                                <div className="flex items-center gap-3">
                                                    <p className="font-bold tabular-nums text-foreground">{formatCurrency(order.total_amount)}</p>
                                                    <ArrowRight aria-hidden="true" className="size-4 text-muted-foreground" />
                                                </div>
                                            </div>
                                        </Link>
                                    ))}
                                </div>
                            )}

                            {orders.last_page > 1 && (
                                <nav aria-label="Orders pagination" className="flex flex-wrap items-center justify-center gap-2">
                                    {orders.links.map((link) =>
                                        link.url ? (
                                            <Link
                                                key={link.label}
                                                href={link.url}
                                                preserveScroll
                                                aria-current={link.active ? 'page' : undefined}
                                                className={
                                                    link.active
                                                        ? 'rounded-md bg-primary px-3 py-1.5 text-sm font-medium text-primary-foreground'
                                                        : 'rounded-md border border-border bg-card px-3 py-1.5 text-sm font-medium text-foreground transition-colors hover:bg-muted'
                                                }
                                                dangerouslySetInnerHTML={{ __html: link.label }}
                                            />
                                        ) : (
                                            <span
                                                key={link.label}
                                                aria-disabled="true"
                                                className="rounded-md border border-border px-3 py-1.5 text-sm text-muted-foreground"
                                                dangerouslySetInnerHTML={{ __html: link.label }}
                                            />
                                        ),
                                    )}
                                </nav>
                            )}
                        </div>
                    </div>
                </div>
            </main>
        </>
    );
}