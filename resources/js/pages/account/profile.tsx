import AccountNav from '@/components/account-nav';
import { logout } from '@/routes';
import { orders as accountOrders } from '@/routes/account';
import { Head, Link, router } from '@inertiajs/react';
import { CalendarDays, Mail, Package, ShieldCheck, UserRound } from 'lucide-react';

type Profile = {
    name: string;
    email: string;
    member_since: string | null;
};

export default function AccountProfile({ profile, summary }: { profile: Profile; summary: { orderCount: number; openOrderCount: number } }) {
    return (
        <>
            <Head title="Profile" />
            <main className="min-h-screen bg-background px-4 py-8 text-foreground sm:px-6 sm:py-10">
                <div className="mx-auto max-w-6xl space-y-6">
                    <div>
                        <p className="text-xs font-semibold uppercase tracking-[0.18em] text-muted-foreground">My account</p>
                        <h1 className="mt-1 text-3xl font-semibold tracking-tight text-foreground">Profile</h1>
                        <p className="mt-1 text-sm text-muted-foreground">The details linked to your account.</p>
                    </div>

                    <div className="grid gap-6 md:grid-cols-[13rem_1fr]">
                        <aside className="md:sticky md:top-6">
                            <AccountNav />
                        </aside>

                        <div className="space-y-6">
                            <section className="overflow-hidden rounded-md border border-border bg-card shadow-card">
                                <div className="flex items-center gap-4 border-b border-border bg-primary px-5 py-6 text-primary-foreground">
                                    <span className="flex size-14 shrink-0 items-center justify-center rounded-full bg-accent text-xl font-bold text-accent-foreground">
                                        {profile.name.charAt(0).toUpperCase()}
                                    </span>
                                    <div className="min-w-0">
                                        <p className="truncate text-xl font-semibold">{profile.name}</p>
                                        <p className="truncate text-sm text-primary-foreground/80">{profile.email}</p>
                                    </div>
                                </div>

                                <dl className="divide-y divide-border">
                                    <div className="flex items-center gap-3 px-5 py-4">
                                        <UserRound aria-hidden="true" className="size-4 text-muted-foreground" />
                                        <dt className="w-28 text-sm text-muted-foreground">Name</dt>
                                        <dd className="font-medium text-foreground">{profile.name}</dd>
                                    </div>
                                    <div className="flex items-center gap-3 px-5 py-4">
                                        <Mail aria-hidden="true" className="size-4 text-muted-foreground" />
                                        <dt className="w-28 text-sm text-muted-foreground">Email</dt>
                                        <dd className="min-w-0 truncate font-medium text-foreground">{profile.email}</dd>
                                    </div>
                                    <div className="flex items-center gap-3 px-5 py-4">
                                        <CalendarDays aria-hidden="true" className="size-4 text-muted-foreground" />
                                        <dt className="w-28 text-sm text-muted-foreground">Member since</dt>
                                        <dd className="font-medium text-foreground">{profile.member_since ?? '—'}</dd>
                                    </div>
                                    <div className="flex items-center gap-3 px-5 py-4">
                                        <ShieldCheck aria-hidden="true" className="size-4 text-muted-foreground" />
                                        <dt className="w-28 text-sm text-muted-foreground">Account</dt>
                                        <dd className="font-medium text-foreground">Verified customer</dd>
                                    </div>
                                </dl>
                            </section>

                            <div className="grid gap-3 sm:grid-cols-2">
                                <Link href={accountOrders.url()} className="rounded-md border border-border bg-card p-5 shadow-card transition hover:border-accent">
                                    <Package aria-hidden="true" className="size-5 text-accent-foreground" />
                                    <p className="mt-3 font-semibold text-foreground">{summary.orderCount} order{summary.orderCount === 1 ? '' : 's'}</p>
                                    <p className="mt-1 text-sm text-muted-foreground">{summary.openOrderCount} currently open</p>
                                </Link>
                                <button
                                    type="button"
                                    onClick={() => router.post(logout.url())}
                                    className="rounded-md border border-error/30 bg-card p-5 text-left shadow-card transition hover:border-error"
                                >
                                    <p className="font-semibold text-error">Sign out</p>
                                    <p className="mt-1 text-sm text-muted-foreground">End this session on this device.</p>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </>
    );
}