import AccountNav from '@/components/account-nav';
import OrderStatusBadge from '@/components/order-status-badge';
import { formatCurrency, formatDate } from '@/lib/format';
import { orders as accountOrders, profile } from '@/routes/account';
import { show as orderShow } from '@/routes/account/orders';
import { index as productsIndex } from '@/routes/products';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowRight, Package, ShoppingBag, Wallet } from 'lucide-react';

type RecentOrder = {
    id: number;
    order_number: string;
    total_amount: number;
    status: string;
    status_label: string;
    payment_status_label: string;
    items_count: number;
    created_at: string | null;
};

type Summary = {
    orderCount: number;
    openOrderCount: number;
    paidTotal: number;
};

export default function Dashboard({ summary, recentOrders }: { summary: Summary; recentOrders: RecentOrder[] }) {
    const { auth } = usePage().props as { auth?: { user?: { name: string } | null } };
    const firstName = auth?.user?.name?.split(' ')[0] ?? 'there';

    const stats = [
        { label: 'Total orders', value: summary.orderCount, icon: ShoppingBag },
        { label: 'Open orders', value: summary.openOrderCount, icon: Package },
        { label: 'Paid to date', value: formatCurrency(summary.paidTotal), icon: Wallet },
    ];

    return (
        <>
            <Head title="My account" />
            <main className="bg-background text-foreground">
                <div className="container-site py-8 sm:py-10">
                    <div className="space-y-6">
                        <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p className="text-[11px] font-semibold uppercase tracking-[0.08em] text-primary">My account</p>
                                <h1 className="mt-1 font-heading text-3xl font-semibold leading-[1.1] tracking-[-0.02em] text-foreground">Hello, {firstName}</h1>
                                <p className="mt-1 text-sm text-muted-foreground">Track orders, manage your details and keep shopping.</p>
                            </div>
                            <Link
                                href={productsIndex.url()}
                                className="inline-flex h-10 w-fit items-center justify-center gap-2 rounded-sm bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                            >
                                Continue shopping <ArrowRight aria-hidden="true" className="size-4" />
                            </Link>
                        </div>

                        <AccountNav />

                        <section aria-label="Account summary" className="grid gap-3 sm:grid-cols-3">
                            {stats.map(({ label, value, icon: Icon }, index) => (
                                <div
                                    key={label}
                                    className="animate-in fade-in slide-in-from-bottom-2 rounded-sm border border-border bg-card p-5 duration-500"
                                    style={{ animationDelay: `${index * 70}ms` }}
                                >
                                    <div className="flex items-center justify-between gap-3">
                                        <p className="text-sm font-medium text-muted-foreground">{label}</p>
                                        <span className="flex size-9 items-center justify-center rounded-sm border border-border bg-background text-primary">
                                            <Icon aria-hidden="true" className="size-4" />
                                        </span>
                                    </div>
                                    <p className="mt-3 font-heading text-2xl font-semibold tabular-nums text-foreground">{value}</p>
                                </div>
                            ))}
                        </section>

                        <section aria-labelledby="recent-orders-title" className="overflow-hidden rounded-sm border border-border bg-card">
                            <div className="flex items-center justify-between gap-3 border-b border-border px-5 py-4">
                                <h2 id="recent-orders-title" className="font-heading text-lg font-semibold text-foreground">Recent orders</h2>
                                <Link href={accountOrders.url()} className="inline-flex items-center gap-1 text-sm font-semibold text-primary transition-colors hover:underline">
                                    View all <ArrowRight aria-hidden="true" className="size-4" />
                                </Link>
                            </div>

                            {recentOrders.length === 0 ? (
                                <div className="flex flex-col items-center px-6 py-14 text-center">
                                    <span className="flex size-12 items-center justify-center rounded-sm bg-muted text-muted-foreground">
                                        <ShoppingBag aria-hidden="true" className="size-6" />
                                    </span>
                                    <p className="mt-4 font-heading text-lg font-semibold text-foreground">No orders yet</p>
                                    <p className="mt-1 text-sm text-muted-foreground">Your first order will show up here.</p>
                                    <Link
                                        href={productsIndex.url()}
                                        className="mt-5 inline-flex h-10 items-center justify-center rounded-sm bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                    >
                                        Start shopping
                                    </Link>
                                </div>
                            ) : (
                                <ul className="divide-y divide-border">
                                    {recentOrders.map((order) => (
                                        <li key={order.id}>
                                            <Link
                                                href={orderShow.url(order.id)}
                                                className="flex flex-wrap items-center gap-3 px-5 py-4 transition-colors hover:bg-muted/60"
                                            >
                                                <div className="min-w-0 flex-1">
                                                    <p className="font-semibold text-foreground">{order.order_number}</p>
                                                    <p className="mt-0.5 text-xs text-muted-foreground">
                                                        {formatDate(order.created_at)} · {order.items_count} item{order.items_count === 1 ? '' : 's'} · {order.payment_status_label}
                                                    </p>
                                                </div>
                                                <OrderStatusBadge status={order.status} label={order.status_label} />
                                                <p className="w-24 text-right font-semibold tabular-nums text-foreground">{formatCurrency(order.total_amount)}</p>
                                                <ArrowRight aria-hidden="true" className="size-4 text-muted-foreground" />
                                            </Link>
                                        </li>
                                    ))}
                                </ul>
                            )}
                        </section>

                        <div className="grid gap-3 sm:grid-cols-2">
                            <Link
                                href={accountOrders.url()}
                                className="group flex items-center justify-between gap-4 rounded-sm border border-border bg-card p-5 transition-colors hover:border-primary/40 hover:bg-muted/40"
                            >
                                <div>
                                    <p className="font-semibold text-foreground">Order history</p>
                                    <p className="mt-1 text-sm text-muted-foreground">Every order, in one place.</p>
                                </div>
                                <ArrowRight aria-hidden="true" className="size-5 shrink-0 text-primary transition-transform group-hover:translate-x-1" />
                            </Link>
                            <Link
                                href={profile.url()}
                                className="group flex items-center justify-between gap-4 rounded-sm border border-border bg-card p-5 transition-colors hover:border-primary/40 hover:bg-muted/40"
                            >
                                <div>
                                    <p className="font-semibold text-foreground">Profile</p>
                                    <p className="mt-1 text-sm text-muted-foreground">Your account details.</p>
                                </div>
                                <ArrowRight aria-hidden="true" className="size-5 shrink-0 text-primary transition-transform group-hover:translate-x-1" />
                            </Link>
                        </div>
                    </div>
                </div>
            </main>
        </>
    );
}
