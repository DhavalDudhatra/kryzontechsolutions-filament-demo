import { Link, usePage } from '@inertiajs/react';
import { addresses, dashboard, orders, profile, wishlist } from '@/routes/account';
import { cn } from '@/lib/utils';
import { Heart, LayoutDashboard, MapPin, Package, UserRound } from 'lucide-react';

const links = [
    { label: 'Overview', href: dashboard.url(), match: '/account', icon: LayoutDashboard },
    { label: 'Orders', href: orders.url(), match: '/account/orders', icon: Package },
    { label: 'Addresses', href: addresses.url(), match: '/account/addresses', icon: MapPin },
    { label: 'Wishlist', href: wishlist.url(), match: '/account/wishlist', icon: Heart },
    { label: 'Profile', href: profile.url(), match: '/account/profile', icon: UserRound },
];

export default function AccountNav() {
    const { url } = usePage();

    return (
        <nav aria-label="Account navigation" className="flex gap-1 overflow-x-auto rounded-md border border-border bg-card p-1 md:flex-col md:overflow-visible">
            {links.map((link) => {
                const active = link.match === '/account'
                    ? url === '/account'
                    : url.startsWith(link.match);
                const Icon = link.icon;

                return (
                    <Link
                        key={link.href}
                        href={link.href}
                        aria-current={active ? 'page' : undefined}
                        className={cn(
                            'inline-flex shrink-0 items-center gap-2 rounded-md px-3 py-2 text-sm font-medium transition-colors md:w-full',
                            active
                                ? 'bg-primary text-primary-foreground'
                                : 'text-muted-foreground hover:bg-muted hover:text-foreground',
                        )}
                    >
                        <Icon aria-hidden="true" className="size-4" />
                        {link.label}
                    </Link>
                );
            })}
        </nav>
    );
}