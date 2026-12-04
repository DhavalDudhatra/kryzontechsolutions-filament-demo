import { useState, useEffect, FormEvent } from 'react';
import { usePage } from '@inertiajs/react';
import { Link, router } from '@inertiajs/react';
import {
    Search,
    Menu,
    X,
    Heart,
    ShoppingCart,
    User,
    LogOut,
    Sun,
    Moon,
    ChevronDown,
    LayoutDashboard,
    ListOrdered,
    MapPin,
    UserRound,
    Home,
    Grid,
} from 'lucide-react';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useAppearance } from '@/hooks/use-appearance';
import { useCart } from '@/hooks/use-cart';
import CartDrawer from '@/components/cart-drawer';
import { index as categoriesIndex } from '@/routes/categories';
import { index as productsIndex } from '@/routes/products';
import { contact, support } from '@/routes';

type HeaderProps = {
    logoLight?: string;
    logoDark?: string;
    wishlistCount?: number;
    showAdmin?: boolean;
};

export default function HeaderCompact({ logoLight, logoDark, wishlistCount = 0, showAdmin = false }: HeaderProps) {
    const { props } = usePage();
    const { resolvedAppearance, updateAppearance } = useAppearance();
    const { count } = useCart();
    const user = (props as any)?.auth?.user ?? null;
    const brandName = (props as any)?.props?.name || 'KryzonMart';
    const [isMenuOpen, setIsMenuOpen] = useState(false);
    const [isCartOpen, setIsCartOpen] = useState(false);
    const [showSlimBar, setShowSlimBar] = useState(true);

    // Handle scroll to shrink header
    useEffect(() => {
        let timeout: ReturnType<typeof setTimeout>;
        let lastScroll = 0;

        const handleScroll = () => {
            const currentScroll = window.pageYOffset;
            if (currentScroll > lastScroll && currentScroll > 100) {
                setShowSlimBar(false);
            } else {
                setShowSlimBar(true);
            }
            lastScroll = currentScroll <= 0 ? 0 : currentScroll;
            clearTimeout(timeout!);
            timeout = setTimeout(() => setShowSlimBar(true), 3000);
        };

        window.addEventListener('scroll', handleScroll, { passive: true });
        return () => window.removeEventListener('scroll', handleScroll);
    }, []);

    const submitSearch = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        const query = new FormData(event.currentTarget).get('search');
        const value = typeof query === 'string' ? query.trim() : '';
        router.get(productsIndex.url(), value ? { search: value } : {}, {
            preserveState: false,
            replace: true,
        });
        setIsMenuOpen(false);
    };

    // Mega menu categories data
    const megaCategories = [
        { id: 1, name: 'Men', href: productsIndex.url({ query: { category: 1 } }) },
        { id: 2, name: 'Women', href: productsIndex.url({ query: { category: 2 } }) },
        { id: 3, name: 'Kids', href: productsIndex.url({ query: { category: 3 } }) },
        { id: 4, name: 'Home & Living', href: productsIndex.url({ query: { category: 4 } }) },
        { id: 5, name: 'Electronics', href: productsIndex.url({ query: { category: 5 } }) },
        { id: 6, name: 'Sports', href: productsIndex.url({ query: { category: 6 } }) },
    ];

    return (
        <>
            {/* Header */}
            <header
                className="border-b border-slate-200 bg-white/95 backdrop-blur-sm shadow-sm transition-all duration-300 data-[state=closed]:transition-none"
                style={resolvedAppearance === 'dark' ? 'background: rgba(30, 36, 40, 0.95)' : 'background: rgba(255, 255, 255, 0.95)'}
            >
                <div className="mx-auto max-w-7xl flex flex-col sm:flex-row items-center justify-between px-4 sm:px-6 lg:px-8">
                    {/* Row 1: Logo + Search + Account/Cart */}
                    <div className="flex items-center gap-2 flex-1 sm:gap-4">
                        {/* Logo */}
                        <Link href="/" className="flex items-center gap-2">
                            <img src={logoLight ?? '/logo-light.svg'} alt='KryzonMart' className='h-8 w-auto transition-opacity group-hover:opacity-90' />
                            <img src={logoDark ?? '/logo-dark.svg'} alt='KryzonMart' className='hidden h-8 w-auto dark:block transition-opacity group-hover:opacity-90' />
                        </Link>

                        {/* Search bar (desktop - wide) */}
                        <form onSubmit={submitSearch} role="search" className="relative flex items-center gap-2">
                            <Search aria-hidden="true" className="size-4 text-slate-400" />
                            <input
                                type="search"
                                name="search"
                                placeholder="Search products..."
                                className="flex-1 bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-900 outline-none placeholder:text-slate-500 dark:bg-zinc-900 dark:border-zinc-700 dark:text-slate-100 dark:placeholder-text-slate-400 focus:border-accent focus:ring-2 focus:ring-accent/20"
                            />
                            <button type="submit" className="bg-accent text-xs font-bold text-slate-950 rounded-lg transition hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-accent/20">
                                Search
                            </button>
                        </form>
                    </div>

                    {/* Right side: Account, Wishlist, Cart */}
                    <div className="flex items-center gap-3">
                        {/* Wishlist */}
                        <Link
                            href={productsIndex.url({ query: { sort: 'newest' }})}
                            aria-label={`Wishlist, ${wishlistCount} items`}
                            className="relative hidden sm:flex size-9 items-center justify-center rounded-lg text-slate-700 transition-colors hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-zinc-800"
                        >
                            <Heart aria-hidden="true" className="size-16" />
                            {wishlistCount > 0 && <span className="absolute right-0.5 top-0.5 flex min-w-4 items-center justify-center rounded-full bg-accent px-1 text-10 font-bold leading-4 text-slate-950">{wishlistCount}</span>}
                        </Link>

                        {/* Cart */}
                        <button
                            type="button"
                            aria-label={`Cart, ${count} items`}
                            aria-haspopup="dialog"
                            onClick={() => { setIsMenuOpen(false); setIsCartOpen(true); }}
                            className="relative inline-flex size-9 items-center justify-center rounded-lg text-slate-700 transition-colors hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-zinc-800"
                        >
                            <ShoppingCart aria-hidden="true" className="size-16" />
                            {count > 0 && <span className="absolute right-0.5 top-0.5 flex min-w-4 items-center justify-center rounded-full bg-accent px-1 text-10 font-bold leading-4 text-slate-950">{count}</span>}
                        </button>

                        {/* Account */}
                        {user ? (
                            <DropdownMenu>
                                <DropdownMenuTrigger asChild>
                                    <button type="button" aria-label="Account menu" className="inline-flex h-9 items-center gap-1.5 rounded-lg px-2 text-slate-700 transition-colors hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-zinc-800">
                                        <span className="flex size-5 items-center justify-center rounded-full bg-slate-900 text-10 font-bold text-white dark:bg-accent dark:text-slate-950">
                                            {user.name?.charAt(0).toUpperCase() ?? 'U'}
                                        </span>
                                        <ChevronDown aria-hidden="true" className="hidden size-3.5 sm:block" />
                                    </button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent align="end" className="w-48 rounded-lg border border-slate-200 bg-white shadow-sm py-1 dark:border-zinc-800 dark:bg-zinc-900">
                                    <DropdownMenuLabel className="px-2 py-1 text-sm font-medium text-slate-900 dark:text-slate-100">Hello, {user.name}</DropdownMenuLabel>
                                    <DropdownMenuSeparator className="my-1 border-t border-slate-200 dark:border-zinc-700" />
                                    <DropdownMenuItem asChild>
                                        <Link href="/account/dashboard" className="flex items-center gap-2 px-2 py-1.5 text-sm text-slate-700 dark:text-slate-200 transition-colors">
                                            <LayoutDashboard aria-hidden="true" className="size-4" /> My Account
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem asChild>
                                        <Link href="/account/orders" className="flex items-center gap-2 px-2 py-1.5 text-sm text-slate-700 dark:text-slate-200 transition-colors">
                                            <ListOrdered aria-hidden="true" className="size-4" /> My Orders
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem asChild>
                                        <Link href="/wishlist" className="flex items-center gap-2 px-2 py-1.5 text-sm text-slate-700 dark:text-slate-200 transition-colors">
                                            <Heart aria-hidden="true" className="size-4" /> Wishlist
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem asChild>
                                        <Link href="/account/addresses" className="flex items-center gap-2 px-2 py-1.5 text-sm text-slate-700 dark:text-slate-200 transition-colors">
                                            <MapPin aria-hidden="true" className="size-4" /> Addresses
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem asChild>
                                        <Link href="/account/profile" className="flex items-center gap-2 px-2 py-1.5 text-sm text-slate-700 dark:text-slate-200 transition-colors">
                                            <UserRound aria-hidden="true" className="size-4" /> Profile
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuSeparator className="my-1 border-t border-slate-200 dark:border-zinc-700" />
                                    <DropdownMenuItem onSelect={() => router.post('/logout')} className="cursor-pointer px-2 py-1 text-sm text-slate-700 dark:text-slate-200 transition-colors">
                                        <LogOut aria-hidden="true" className="size-4" /> Sign out
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        ) : (
                            <Link href="/login" className="hidden h-9 items-center rounded-lg bg-accent text-xs font-bold text-slate-950 transition-colors hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-accent/20 sm:inline-flex">
                                Sign in
                            </Link>
                        )}

                        {/* Hamburger menu (lg:hidden) */}
                        <button
                            type="button"
                            aria-label="Open menu"
                            aria-expanded={isMenuOpen}
                            aria-controls="mobile-nav"
                            onClick={() => setIsMenuOpen((isOpen) => !isOpen)}
                            className="inline-flex size-9 items-center justify-center rounded-lg text-slate-700 transition-colors hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-zinc-800 lg:hidden focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-zinc-800"
                        >
                            <span className="relative block size-18px" aria-hidden="true">
                                <Menu className={`absolute inset-0 size-18px transition-transform duration-200 ${isMenuOpen ? 'rotate-90 opacity-0' : 'rotate-0 opacity-100'}`} />
                                <X className={`absolute inset-0 size-18px transition-all duration-200 ${isMenuOpen ? 'rotate-0 opacity-100' : '-rotate-90 opacity-0'}`} />
                            </span>
                        </button>
                    </div>
                </div>
            </header>

            {/* Row 2: Navigation menu (mega menu + links) - visible on desktop */}
            <nav className="hidden sm:block border-t border-slate-200 dark:border-zinc-800">
                <div className="mx-auto max-w-7xl flex flex-col sm:flex-row gap-2 px-4 sm:px-6 lg:px-8 py-2">
                    {/* Mega menu for Categories */}
                    <div className="relative w-full sm:w-auto">
                        <div>
                            <button
                                type="button"
                                aria-haspopup="menu"
                                aria-expanded="false"
                                className="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition-colors hover:text-slate-950 dark:text-zinc-300 dark:hover:text-white bg-white dark:bg-zinc-900 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-zinc-800"
                            >
                                <ChevronDown aria-hidden="true" className="size-4" />
                                <span className="hidden sm:inline text-xs font-medium">Categories</span>
                            </button>
                        </div>
                        {/* Expanded mega menu when menu is open */}
                        {isMenuOpen && (
                            <div className="mt-4 rounded-lg border border-slate-200 bg-white dark:border-zinc-800 dark:bg-zinc-900 p-4 sm:p-6 max-h-80 overflow-y-auto fade-in">
                                <p className="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-zinc-500">Shop by category</p>
                                <div className="grid grid-cols-2 gap-2 mt-3">
                                    {megaCategories.map((cat) => (
                                        <Link
                                            key={cat.id}
                                            href={cat.href}
                                            onClick={() => setIsMenuOpen(false)}
                                            className="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-800 transition-colors hover:bg-slate-100 dark:text-slate-100 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:focus:ring-zinc-800"
                                        >
                                            <img src={`/categories/${cat.name.toLowerCase().replace('&', 'and')}.jpg`} alt={cat.name} className='size-12 rounded' />
                                            {cat.name}
                                        </Link>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>

                    {/* Nav links: New Arrivals, Offers, Support */}
                    <div className="flex items-center gap-6 sm:gap-8">
                        <Link href="/new-arrivals" className="text-xs font-medium text-slate-600 transition-colors hover:text-accent dark:text-zinc-400 dark:hover:text-accent">New Arrivals</Link>
                        <Link href="/offers" className="text-xs font-medium text-slate-600 transition-colors hover:text-accent dark:text-zinc-400 dark:hover:text-accent">Offers</Link>
                        <Link href="/support" className="text-xs font-medium text-slate-600 transition-colors hover:text-accent dark:text-zinc-400 dark:hover:text-accent">Support</Link>
                    </div>
                </div>
            </nav>

            {/* Slim bar (visible) - Free delivery, returns, WhatsApp */}
            <div className="border-b border-slate-200 dark:border-zinc-800 bg-white/95 backdrop-blur-sm">
                <div className="mx-auto max-w-7xl flex px-4 sm:px-6 lg:px-8 py-2">
                    <div className="flex items-center gap-8 text-xs text-slate-600 dark:text-zinc-400">
                        <span>Free delivery over Rs 500</span>
                        <span>7-day returns</span>
                        <span className='flex items-center gap-2'>
                            <Sun aria-hidden="true" className="size-4 text-warning" />
                            <span>WhatsApp: +91-98765-43210</span>
                        </span>
                    </div>
                </div>
            </div>

            {/* Mobile bottom tab bar - visible on mobile */}
            <div className="border-t border-slate-200 bg-white dark:border-zinc-800 dark:bg-zinc-950 fixed bottom-0 left-0 right-0">
                <div className="mx-auto max-w-7xl flex h-14 items-center justify-between px-4 sm:px-6">
                    <Link href="/" className="flex flex-col items-center gap-1 text-xs font-medium text-slate-600 hover:text-accent dark:text-zinc-400 dark:hover:text-accent transition-colors">
                        <Home aria-hidden="true" className="size-16" /> Home
                    </Link>
                    <Link href="/categories" className="flex flex-col items-center gap-1 text-xs font-medium text-slate-600 hover:text-accent dark:text-zinc-400 dark:hover:text-accent transition-colors">
                        <Grid aria-hidden="true" className="size-16" /> Categories
                    </Link>
                    <Link href="/cart" className="flex flex-col items-center gap-1 text-xs font-medium text-slate-600 hover:text-accent dark:text-zinc-400 dark:hover:text-accent transition-colors">
                        <ShoppingCart aria-hidden="true" className="size-16" /> Cart
                    </Link>
                    <Link href="/account/dashboard" className="flex flex-col items-center gap-1 text-xs font-medium text-slate-600 hover:text-accent dark:text-zinc-400 dark:hover:text-accent transition-colors">
                        <UserRound aria-hidden="true" className="size-16" /> Account
                    </Link>
                </div>
            </div>
        </>
    );
}