import { useEffect, useState, type FormEvent } from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import {
    ChevronDown,
    CreditCard,
    Grid2X2,
    Heart,
    Home,
    LogOut,
    Menu,
    Moon,
    Search,
    ShoppingCart,
    Sun,
    User,
    X,
} from 'lucide-react';
import BrandMark from '@/components/brand-mark';
import CartDrawer from '@/components/cart-drawer';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useAppearance } from '@/hooks/use-appearance';
import { useCart } from '@/hooks/use-cart';
import { formatCurrency } from '@/lib/format';
import { about, contact, faqs, home, login, logout, register, support } from '@/routes';
import { addresses as accountAddresses, dashboard as accountDashboard, orders as accountOrders, profile as accountProfile, wishlist } from '@/routes/account';
import { index as categoriesIndex } from '@/routes/categories';
import { index as productsIndex, show as productShow } from '@/routes/products';

type Category = { id: number; name: string; products_count?: number };
type Product = { id: number; name: string; price: number; image: string | null };

const navLinks = [
    { label: 'New arrivals', href: productsIndex.url({ query: { sort: 'newest' } }) },
    { label: 'Shop all', href: productsIndex.url() },
    { label: 'Support', href: support.url() },
    { label: 'Contact', href: contact.url() },
    { label: 'About', href: about.url() },
];

const accountLinks = [
    { label: 'My account', href: accountDashboard.url() },
    { label: 'Orders', href: accountOrders.url() },
    { label: 'Wishlist', href: wishlist.url() },
    { label: 'Addresses', href: accountAddresses.url() },
    { label: 'Profile', href: accountProfile.url() },
];

// Brand mark is shared by navbar, footer, and auth screens.

export default function Navbar() {
    const { url, props } = usePage();
    const { auth, wishlistCount = 0 } = props as Record<string, any>;
    const categories = (Array.isArray(props.categories) ? props.categories : []) as Category[];
    const productsProp = props.products as Product[] | { data?: Product[] } | null | undefined;
    const products: Product[] = Array.isArray(productsProp)
        ? productsProp
        : Array.isArray(productsProp?.data)
          ? productsProp.data
          : [];
    const settings = (props.settings ?? {}) as { default_no_image?: string };
    const fallbackImage = settings.default_no_image || '/no-images.jpeg';

    const [isMenuOpen, setIsMenuOpen] = useState(false);
    const [isCartOpen, setIsCartOpen] = useState(false);
    const [isCategoriesOpen, setIsCategoriesOpen] = useState(false);
    const [isCompact, setIsCompact] = useState(false);
    const { count } = useCart();
    const { resolvedAppearance, updateAppearance } = useAppearance();

    const currentSearch = new URLSearchParams(url.split('?')[1] ?? '').get('search') ?? '';
    const user = auth?.user ?? null;
    const featured = products.find((product) => product.image) ?? products[0] ?? null;

    useEffect(() => {
        const onScroll = () => setIsCompact(window.scrollY > 24);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    useEffect(() => {
        const onKeyDown = (event: KeyboardEvent) => {
            if (event.key === 'Escape') {
                setIsCategoriesOpen(false);
                setIsMenuOpen(false);
            }
        };
        window.addEventListener('keydown', onKeyDown);
        return () => window.removeEventListener('keydown', onKeyDown);
    }, []);

    const submitSearch = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        const data = new FormData(event.currentTarget);
        const search = String(data.get('search') ?? '').trim();
        const category = String(data.get('category') ?? '');
        router.get(productsIndex.url(), {
            ...(search ? { search } : {}),
            ...(category ? { category } : {}),
        });
        setIsMenuOpen(false);
    };

    const searchForm = (id: string, className: string) => (
        <form id={id} onSubmit={submitSearch} className={className} role="search">
            <label htmlFor={`${id}-category`} className="sr-only">Search in category</label>
            <select
                id={`${id}-category`}
                name="category"
                aria-label="Search in category"
                className="h-11 shrink-0 rounded-l-md border-r border-border bg-card px-2 text-sm text-muted-foreground outline-none focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring sm:px-3"
            >
                <option value="">All</option>
                {categories.map((category) => (
                    <option key={category.id} value={category.id}>{category.name}</option>
                ))}
            </select>
            <label htmlFor={`${id}-search`} className="sr-only">Search products</label>
            <input
                id={`${id}-search`}
                name="search"
                type="search"
                defaultValue={currentSearch}
                placeholder="Search products, brands, categories"
                className="h-11 min-w-0 flex-1 bg-card px-3 text-sm text-foreground placeholder:text-muted-foreground outline-none focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-ring"
            />
            <button
                type="submit"
                aria-label="Search"
                className="flex h-11 shrink-0 items-center justify-center gap-2 rounded-r-md bg-primary px-3 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 sm:px-4"
            >
                <Search className="size-4" aria-hidden="true" />
                <span className="hidden sm:inline">Search</span>
            </button>
        </form>
    );

    return (
        <>
        <header className="sticky top-0 z-30 border-b border-border bg-background/95 backdrop-blur-sm">
            {!isCompact && (
                <div className="hidden border-b border-border bg-primary text-primary-foreground lg:block">
                    <div className="container-site flex h-8 items-center justify-between gap-4 text-xs">
                        <span className="inline-flex items-center gap-2">
                            <CreditCard className="size-3.5" aria-hidden="true" />
                            UPI &amp; cash on delivery available
                        </span>
                        <div className="flex items-center gap-4">
                            <Link href={support.url()} className="hover:text-primary-foreground">Support</Link>
                            <Link href={faqs.url()} className="hover:text-primary-foreground">FAQs</Link>
                        </div>
                    </div>
                </div>
            )}

            <div className="container-site flex h-[60px] items-center gap-2 sm:gap-3">
                <button
                    type="button"
                    aria-label="Open menu"
                    aria-expanded={isMenuOpen}
                    onClick={() => setIsMenuOpen(true)}
                    className="flex size-10 shrink-0 items-center justify-center rounded-sm text-foreground hover:bg-muted lg:hidden"
                >
                    <Menu className="size-5" aria-hidden="true" />
                </button>

                <Link href={home.url()} className="shrink-0" aria-label="KryzonMart home">
                    <BrandMark compact />
                </Link>

                <div className="hidden min-w-0 flex-1 lg:block">
                    {searchForm('desktop-search', 'mx-auto flex h-10 w-full max-w-2xl items-center rounded-sm border border-border bg-card')}
                </div>

                <div className="ml-auto flex shrink-0 items-center gap-0.5 sm:gap-1">
                    <Link href={wishlist.url()} aria-label={`Wishlist, ${wishlistCount} items`} className="relative hidden size-10 items-center justify-center rounded-sm text-foreground hover:bg-muted sm:flex">
                        <Heart className="size-5" aria-hidden="true" />
                        {wishlistCount > 0 && <span className="absolute right-1 top-1 flex min-w-4 items-center justify-center rounded-full bg-primary px-1 text-xs font-bold leading-4 text-primary-foreground">{wishlistCount}</span>}
                    </Link>

                    <button type="button" onClick={() => setIsCartOpen(true)} aria-label={`Cart, ${count} items`} className="relative hidden size-10 items-center justify-center rounded-sm text-foreground hover:bg-muted lg:flex">
                        <ShoppingCart className="size-5" aria-hidden="true" />
                        {count > 0 && <span className="absolute right-1 top-1 flex min-w-4 items-center justify-center rounded-full bg-primary px-1 text-xs font-bold leading-4 text-primary-foreground">{count}</span>}
                    </button>

                    {user ? (
                        <DropdownMenu>
                            <DropdownMenuTrigger asChild>
                                <button type="button" aria-label="Account menu" className="hidden size-10 items-center justify-center rounded-sm text-foreground hover:bg-muted lg:flex">
                                    <span className="flex size-7 items-center justify-center rounded-sm bg-primary text-xs font-semibold text-primary-foreground">
                                        {user.name?.charAt(0).toUpperCase() ?? 'U'}
                                    </span>
                                </button>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent align="end" className="w-48">
                                {accountLinks.map((item) => (
                                    <DropdownMenuItem key={item.label} asChild>
                                        <Link href={item.href}>{item.label}</Link>
                                    </DropdownMenuItem>
                                ))}
                                <DropdownMenuSeparator />
                                <DropdownMenuItem asChild>
                                    <button type="button" onClick={() => updateAppearance(resolvedAppearance === 'dark' ? 'light' : 'dark')} className="flex w-full items-center gap-2">
                                        {resolvedAppearance === 'dark' ? <Sun className="size-4" aria-hidden="true" /> : <Moon className="size-4" aria-hidden="true" />}
                                        {resolvedAppearance === 'dark' ? 'Light mode' : 'Dark mode'}
                                    </button>
                                </DropdownMenuItem>
                                <DropdownMenuSeparator />
                                <DropdownMenuItem asChild>
                                    <button type="button" onClick={() => router.post(logout.url())} className="flex w-full items-center gap-2">
                                        <LogOut className="size-4" aria-hidden="true" />
                                        Sign out
                                    </button>
                                </DropdownMenuItem>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    ) : (
                        <Link href={login.url()} className="hidden h-10 items-center rounded-sm bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 lg:inline-flex">
                            Sign in
                        </Link>
                    )}
                </div>
            </div>

            <div className="border-t border-border bg-background px-4 py-2 lg:hidden">
                {searchForm('mobile-search', 'mx-auto flex min-h-11 w-full max-w-2xl items-center overflow-hidden rounded-md border border-border bg-card shadow-sm')}
            </div>

            <nav aria-label="Main navigation" className="hidden border-t border-border lg:block">
                <div className="container-site flex h-10 items-center gap-5">
                    <div className="relative" onMouseLeave={() => setIsCategoriesOpen(false)}>
                        <button
                            type="button"
                            aria-expanded={isCategoriesOpen}
                            aria-controls="category-mega-menu"
                            onClick={() => setIsCategoriesOpen((open) => !open)}
                            className="inline-flex h-10 items-center gap-2 text-sm font-semibold text-foreground hover:text-primary"
                        >
                            <Grid2X2 className="size-4" aria-hidden="true" />
                            Categories
                            <ChevronDown className={`size-4 transition-transform ${isCategoriesOpen ? 'rotate-180' : ''}`} aria-hidden="true" />
                        </button>

                        {isCategoriesOpen && (
                            <div id="category-mega-menu" className="absolute left-0 top-full z-40 w-[640px] rounded-sm border border-border bg-card p-4 shadow-md">
                                <div className="grid grid-cols-[1fr_220px] gap-4">
                                    <div>
                                        <ul className="grid grid-cols-2 gap-x-4 gap-y-1">
                                            {categories.map((category) => (
                                                <li key={category.id}>
                                                    <Link href={productsIndex.url({ query: { category: category.id } })} onClick={() => setIsCategoriesOpen(false)} className="block rounded-sm px-2 py-1.5 text-sm text-foreground hover:bg-muted hover:text-primary">
                                                        {category.name}
                                                    </Link>
                                                </li>
                                            ))}
                                            {categories.length === 0 && (
                                                <li>
                                                    <Link href={categoriesIndex.url()} onClick={() => setIsCategoriesOpen(false)} className="block rounded-sm px-2 py-1.5 text-sm text-foreground hover:bg-muted hover:text-primary">
                                                        All categories
                                                    </Link>
                                                </li>
                                            )}
                                        </ul>
                                        <Link href={categoriesIndex.url()} className="mt-3 inline-block text-sm font-semibold text-primary hover:underline">
                                            Browse all categories
                                        </Link>
                                    </div>
                                    <div className="border-l border-border pl-4">
                                        <p className="mb-2 text-xs font-semibold uppercase tracking-[0.08em] text-muted-foreground">Featured</p>
                                        {featured ? (
                                            <Link href={productShow.url(String(featured.id))} className="group block">
                                                <div className="k-cut overflow-hidden rounded-sm border border-border bg-muted">
                                                    <img src={featured.image || fallbackImage} alt={featured.name} loading="lazy" decoding="async" className="aspect-[4/5] w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]" />
                                                </div>
                                                <p className="mt-2 line-clamp-2 font-heading text-sm font-medium text-foreground group-hover:text-primary">{featured.name}</p>
                                                <p className="text-sm font-semibold tabular-nums text-foreground">{formatCurrency(Number(featured.price))}</p>
                                            </Link>
                                        ) : (
                                            <Link href={productsIndex.url()} className="text-sm text-muted-foreground hover:text-primary">See all products</Link>
                                        )}
                                    </div>
                                </div>
                            </div>
                        )}
                    </div>

                    {navLinks.map((item) => (
                        <Link key={item.label} href={item.href} className="inline-flex h-10 items-center text-sm text-muted-foreground hover:text-foreground">
                            {item.label}
                        </Link>
                    ))}
                    <Link href={faqs.url()} className="ml-auto inline-flex h-10 items-center text-sm text-muted-foreground hover:text-foreground">
                        FAQs
                    </Link>
                </div>
            </nav>

            {isMenuOpen && (
                <div className="km-menu-enter fixed inset-0 z-50 bg-background lg:hidden">
                    <div className="flex h-[60px] items-center justify-between border-b border-border px-4">
                        <Link href={home.url()} onClick={() => setIsMenuOpen(false)} aria-label="KryzonMart home">
                            <BrandMark compact />
                        </Link>
                        <button type="button" aria-label="Close menu" onClick={() => setIsMenuOpen(false)} className="flex size-10 items-center justify-center rounded-sm hover:bg-muted">
                            <X className="size-5" aria-hidden="true" />
                        </button>
                    </div>
                    <div className="h-[calc(100dvh-60px)] overflow-y-auto px-4 py-4">
                        {searchForm('drawer-search', 'mb-4 flex h-10 w-full items-center rounded-sm border border-border bg-card')}
                        <p className="mb-2 text-xs font-semibold uppercase tracking-[0.08em] text-muted-foreground">Shop</p>
                        <nav aria-label="Mobile navigation" className="mb-5 grid gap-0.5">
                            {navLinks.map((item) => (
                                <Link key={item.label} href={item.href} onClick={() => setIsMenuOpen(false)} className="rounded-sm px-2 py-2.5 text-sm hover:bg-muted">{item.label}</Link>
                            ))}
                            <Link href={categoriesIndex.url()} onClick={() => setIsMenuOpen(false)} className="rounded-sm px-2 py-2.5 text-sm hover:bg-muted">All categories</Link>
                            {categories.map((category) => (
                                <Link key={category.id} href={productsIndex.url({ query: { category: category.id } })} onClick={() => setIsMenuOpen(false)} className="rounded-sm px-2 py-2.5 text-sm text-muted-foreground hover:bg-muted hover:text-foreground">
                                    {category.name}
                                </Link>
                            ))}
                        </nav>
                        <p className="mb-2 text-xs font-semibold uppercase tracking-[0.08em] text-muted-foreground">Account</p>
                        <nav aria-label="Account navigation" className="grid gap-0.5">
                            {(user ? accountLinks : [{ label: 'Sign in', href: login.url() }, { label: 'Create account', href: register.url() }]).map((item) => (
                                <Link key={item.label} href={item.href} onClick={() => setIsMenuOpen(false)} className="rounded-sm px-2 py-2.5 text-sm hover:bg-muted">{item.label}</Link>
                            ))}
                            {user && (
                                <button type="button" onClick={() => router.post(logout.url())} className="flex items-center gap-2 rounded-sm px-2 py-2.5 text-left text-sm hover:bg-muted">
                                    <LogOut className="size-4" aria-hidden="true" /> Sign out
                                </button>
                            )}
                        </nav>
                    </div>
                </div>
            )}
        </header>

            <nav aria-label="Quick navigation" className="fixed inset-x-0 bottom-0 z-40 grid h-[calc(3.5rem+env(safe-area-inset-bottom))] grid-cols-4 border-t border-border bg-card pb-[env(safe-area-inset-bottom)] lg:hidden">
                <Link href={home.url()} className="flex flex-col items-center justify-center gap-0.5 text-xs text-muted-foreground hover:text-primary"><Home className="size-5" aria-hidden="true" />Home</Link>
                <Link href={categoriesIndex.url()} className="flex flex-col items-center justify-center gap-0.5 text-xs text-muted-foreground hover:text-primary"><Grid2X2 className="size-5" aria-hidden="true" />Categories</Link>
                <button type="button" onClick={() => setIsCartOpen(true)} className="relative flex flex-col items-center justify-center gap-0.5 text-xs text-muted-foreground hover:text-primary">
                    <ShoppingCart className="size-5" aria-hidden="true" />
                    {count > 0 && <span className="absolute right-[22%] top-1 flex min-w-4 items-center justify-center rounded-full bg-primary px-1 text-xs font-bold leading-4 text-primary-foreground">{count}</span>}
                    Cart
                </button>
                <Link href={user ? accountDashboard.url() : login.url()} className="flex flex-col items-center justify-center gap-0.5 text-xs text-muted-foreground hover:text-primary"><User className="size-5" aria-hidden="true" />Account</Link>
            </nav>

            <CartDrawer open={isCartOpen} onOpenChange={setIsCartOpen} />
        </>
    );
}
