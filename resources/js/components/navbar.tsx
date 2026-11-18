import { Toggle } from '@/components/ui/toggle';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useAppearance } from '@/hooks/use-appearance';
import { Link, router, usePage } from '@inertiajs/react';
import { home } from '@/routes/index';
import { useCart } from '@/hooks/use-cart';
import { ChevronDown, Menu, Moon, Search, ShoppingCart, Sun, User, X } from 'lucide-react';
import type { FormEvent } from 'react';
import { useState } from 'react';

export default function Navbar() {
    const { url, props } = usePage();
    const { logo, name, auth } = props as Record<string, any>;
    const { resolvedAppearance, updateAppearance } = useAppearance();
    const [isMenuOpen, setIsMenuOpen] = useState(false);
    const { count } = useCart();
    const appName = name || import.meta.env.VITE_APP_NAME || 'KryzonTechSolutions';
    const darkLogo = logo?.dark ?? '/logo-dark.svg';
    const params = new URLSearchParams(url.split('?')[1] ?? '');
    const currentSearch = params.get('search') ?? '';
    const user = auth?.user ?? null;

    const submitSearch = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        const query = new FormData(event.currentTarget).get('search');
        const value = typeof query === 'string' ? query.trim() : '';
        router.get('/products', value ? { search: value } : {}, {
            preserveState: false,
            replace: true,
        });
        setIsMenuOpen(false);
    };

    return (
        <header className="sticky top-0 z-30 bg-slate-950 text-slate-100 shadow-md">
            {/* Marketplace-style primary bar */}
            <div className="mx-auto flex min-h-14 max-w-7xl items-center gap-3 px-4 sm:gap-4 sm:px-6">
                <Link href={home.url()} className="flex shrink-0 items-center" aria-label={appName} onClick={() => setIsMenuOpen(false)}>
                    <img src={darkLogo} alt={appName} className="h-8 w-auto" />
                </Link>

                {/* Search — desktop */}
                <form onSubmit={submitSearch} role="search" className="hidden min-w-0 flex-1 md:block">
                    <label htmlFor="site-search" className="sr-only">Search products</label>
                    <div className="flex overflow-hidden rounded-md bg-white focus-within:ring-2 focus-within:ring-amber-400">
                        <input
                            id="site-search"
                            name="search"
                            type="search"
                            defaultValue={currentSearch}
                            placeholder="Search for products, brands and more"
                            className="w-full min-w-0 px-3 py-2 text-sm text-slate-900 outline-none placeholder:text-slate-500"
                        />
                        <button
                            type="submit"
                            aria-label="Search"
                            className="flex items-center justify-center bg-amber-400 px-3 text-slate-950 transition hover:bg-amber-300"
                        >
                            <Search aria-hidden="true" className="size-5" />
                        </button>
                    </div>
                </form>

                <div className="ml-auto flex shrink-0 items-center gap-1.5 sm:gap-2">
                    <Toggle
                        aria-label="Toggle dark mode"
                        pressed={resolvedAppearance === 'dark'}
                        onPressedChange={() =>
                            updateAppearance(resolvedAppearance === 'dark' ? 'light' : 'dark')
                        }
                        className="text-slate-100 hover:bg-white/10 hover:text-white"
                    >
                        {resolvedAppearance === 'dark' ? (
                            <Sun aria-hidden="true" className="size-4" />
                        ) : (
                            <Moon aria-hidden="true" className="size-4" />
                        )}
                    </Toggle>

                    <Link
                        href="/cart"
                        aria-label={`Cart, ${count} item${count === 1 ? '' : 's'}`}
                        className="relative inline-flex size-10 items-center justify-center rounded-md text-slate-100 transition hover:bg-white/10"
                        onClick={() => setIsMenuOpen(false)}
                    >
                        <ShoppingCart aria-hidden="true" className="size-5" />
                        {count > 0 && (
                            <span className="absolute -right-0.5 -top-0.5 flex min-w-5 items-center justify-center rounded-full bg-amber-400 px-1 text-[10px] font-bold leading-5 text-slate-950">
                                {count}
                            </span>
                        )}
                    </Link>

                    {user ? (
                        <DropdownMenu>
                            <DropdownMenuTrigger asChild>
                                <button
                                    type="button"
                                    aria-label="Account menu"
                                    className="inline-flex items-center gap-1 rounded-md px-2 py-2 text-xs font-semibold text-slate-100 transition hover:bg-white/10 sm:text-sm"
                                >
                                    <User aria-hidden="true" className="size-5 sm:hidden" />
                                    <span className="hidden max-w-32 truncate sm:block">{user.name}</span>
                                    <ChevronDown aria-hidden="true" className="hidden size-4 sm:block" />
                                </button>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent align="end" className="w-48">
                                <DropdownMenuLabel>Hello, {user.name}</DropdownMenuLabel>
                                <DropdownMenuSeparator />
                                <DropdownMenuItem asChild>
                                    <Link href="/account/orders">My Orders</Link>
                                </DropdownMenuItem>
                                <DropdownMenuItem asChild>
                                    <Link href="/account/profile">Profile</Link>
                                </DropdownMenuItem>
                                <DropdownMenuSeparator />
                                <DropdownMenuItem
                                    onSelect={() => {
                                        router.post('/logout');
                                    }}
                                    className="cursor-pointer"
                                >
                                    Sign out
                                </DropdownMenuItem>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    ) : (
                        <div className="hidden items-center gap-2 sm:flex">
                            <Link href="/register" className="px-2 py-2 text-xs font-semibold text-slate-100 transition hover:text-white sm:text-sm">
                                Sign up
                            </Link>
                            <Link
                                href="/login"
                                className="rounded-md bg-amber-400 px-3 py-2 text-xs font-bold text-slate-950 transition hover:bg-amber-300 sm:text-sm"
                            >
                                Sign in
                            </Link>
                        </div>
                    )}

                    <button
                        type="button"
                        aria-label={isMenuOpen ? 'Close menu' : 'Open menu'}
                        aria-expanded={isMenuOpen}
                        aria-controls="mobile-navigation"
                        onClick={() => setIsMenuOpen((isOpen) => !isOpen)}
                        className="inline-flex size-10 items-center justify-center rounded-md text-slate-100 transition hover:bg-white/10 md:hidden"
                    >
                        {isMenuOpen ? <X aria-hidden="true" className="size-5" /> : <Menu aria-hidden="true" className="size-5" />}
                    </button>
                </div>
            </div>

            {/* Marketplace-style sub-bar */}
            <div className="hidden border-t border-white/10 md:block">
                <nav aria-label="Shop navigation" className="mx-auto flex max-w-7xl items-center gap-6 px-6 py-1.5 text-xs text-slate-300">
                    <Link href="/" className="transition hover:text-white">Home</Link>
                    <Link href="/products" className="transition hover:text-white">All Products</Link>
                    <Link href="/products?search=deals" className="transition hover:text-white">Today's Deals</Link>
                    <Link href="/contact" className="transition hover:text-white">Contact Us</Link>
                    <Link href="/support" className="transition hover:text-white">Customer Service</Link>
                    <Link href="/faqs" className="transition hover:text-white">FAQs</Link>
                </nav>
            </div>

            {/* Mobile panel */}
            {isMenuOpen && (
                <div id="mobile-navigation" className="border-t border-white/10 md:hidden">
                    <form onSubmit={submitSearch} role="search" className="px-4 pt-3">
                        <label htmlFor="site-search-mobile" className="sr-only">Search products</label>
                        <div className="flex overflow-hidden rounded-md bg-white focus-within:ring-2 focus-within:ring-amber-400">
                            <input
                                id="site-search-mobile"
                                name="search"
                                type="search"
                                defaultValue={currentSearch}
                                placeholder="Search for products, brands and more"
                                className="w-full min-w-0 px-3 py-2 text-sm text-slate-900 outline-none placeholder:text-slate-500"
                            />
                            <button type="submit" aria-label="Search" className="flex items-center justify-center bg-amber-400 px-3 text-slate-950">
                                <Search aria-hidden="true" className="size-5" />
                            </button>
                        </div>
                    </form>
                    <nav aria-label="Mobile navigation" className="flex flex-col gap-1 px-3 py-3 text-sm">
                        <Link href="/" onClick={() => setIsMenuOpen(false)} className="rounded-md px-3 py-2.5 text-slate-100 transition hover:bg-white/10">Home</Link>
                        <Link href="/products" onClick={() => setIsMenuOpen(false)} className="rounded-md px-3 py-2.5 text-slate-100 transition hover:bg-white/10">All Products</Link>
                        <Link href="/contact" onClick={() => setIsMenuOpen(false)} className="rounded-md px-3 py-2.5 text-slate-100 transition hover:bg-white/10">Contact Us</Link>
                        <Link href="/support" onClick={() => setIsMenuOpen(false)} className="rounded-md px-3 py-2.5 text-slate-100 transition hover:bg-white/10">Customer Service</Link>
                        <Link href="/faqs" onClick={() => setIsMenuOpen(false)} className="rounded-md px-3 py-2.5 text-slate-100 transition hover:bg-white/10">FAQs</Link>
                        {!user && (
                            <div className="mt-1 flex gap-2 border-t border-white/10 px-3 pt-3">
                                <Link href="/register" onClick={() => setIsMenuOpen(false)} className="flex-1 rounded-md border border-white/20 px-3 py-2 text-center text-sm font-semibold text-slate-100">Sign up</Link>
                                <Link href="/login" onClick={() => setIsMenuOpen(false)} className="flex-1 rounded-md bg-amber-400 px-3 py-2 text-center text-sm font-bold text-slate-950">Sign in</Link>
                            </div>
                        )}
                        {user && (
                            <div className="mt-1 flex flex-col gap-1 border-t border-white/10 px-3 pt-3">
                                <p className="px-1 text-xs uppercase tracking-wide text-slate-400">Hello, {user.name}</p>
                                <Link href="/account/orders" onClick={() => setIsMenuOpen(false)} className="rounded-md px-3 py-2.5 text-slate-100 transition hover:bg-white/10">My Orders</Link>
                                <Link href="/account/profile" onClick={() => setIsMenuOpen(false)} className="rounded-md px-3 py-2.5 text-slate-100 transition hover:bg-white/10">Profile</Link>
                                <button type="button" onClick={() => router.post('/logout')} className="rounded-md px-3 py-2.5 text-left text-slate-100 transition hover:bg-white/10">Sign out</button>
                            </div>
                        )}
                    </nav>
                </div>
            )}
        </header>
    );
}
