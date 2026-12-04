import { usePage } from '@inertiajs/react';
import { Link, router } from '@inertiajs/react';
import { MapPin, Headphones, Mail, ShoppingBag } from 'lucide-react';

type FooterProps = {
    logoLight?: string;
    logoDark?: string;
    brandName?: string;
};

export default function FooterCompact({ logoLight, logoDark, brandName = 'KryzonMart' }: FooterProps) {
    const { props } = usePage();
    const user = (props as any)?.auth?.user ?? null;

    const legalLinks = [
        { label: 'Privacy Policy', href: '/privacy-policy' },
        { label: 'Terms and Conditions', href: '/terms-and-conditions' },
        { label: 'Return Policy', href: '/return-policy' },
        { label: 'Cancellation Policy', href: '/cancellation-policy' },
        { label: 'Shipping Policy', href: '/shipping-policy' },
        { label: 'Payment Information', href: '/payment-information' },
        { label: 'Cookie Policy', href: '/cookie-policy' },
    ];

    return (
        <footer className="border-t border-slate-200 bg-white dark:border-zinc-800 dark:bg-zinc-950">
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="grid gap-8 sm:grid-cols-2 lg:grid-cols-5">

                    {/* Brand + Description */}
                    <div className="flex flex-col gap-4">
                        <Link href="/" className="flex items-center gap-2">
                            <img src={logoLight ?? '/logo-light.svg'} alt={brandName} className='h-8 w-auto dark:hidden' />
                            <img src={logoDark ?? '/logo-dark.svg'} alt={brandName} className='hidden h-8 w-auto dark:block' />
                        </Link>
                        <p className="text-sm leading-relaxed text-slate-600 dark:text-zinc-400">
                            {brandName} is a professional marketplace connecting sellers with shoppers across India. Discover everyday products, clear prices and dependable delivery.
                        </p>
                        <p className="text-xs text-slate-500 dark:text-zinc-400">
                            Serving customers across India
                        </p>
                    </div>

                    {/* Shop */}
                    <div className="flex flex-col gap-3">
                        <p className="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-zinc-500">Shop</p>
                        <nav aria-label="Shop">
                            <ul className="flex flex-col gap-1.5">
                                <li><Link href="/" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">All Products</Link></li>
                                <li><Link href="/categories" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">All Categories</Link></li>
                                <li><Link href="/new-arrivals" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">New Arrivals</Link></li>
                                <li><Link href="/cart" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">Shopping Cart</Link></li>
                            </ul>
                        </nav>
                    </div>

                    {/* Customer Service */}
                    <div className="flex flex-col gap-3">
                        <p className="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-zinc-500">Customer Service</p>
                        <nav aria-label="Customer Service">
                            <ul className="flex flex-col gap-1.5">
                                <li><Link href="/contact" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">Contact Us</Link></li>
                                <li><Link href="/support" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">Help Center</Link></li>
                                <li><Link href="/faqs" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">FAQs</Link></li>
                            </ul>
                        </nav>
                    </div>

                    {/* Legal */}
                    <div className="flex flex-col gap-3">
                        <p className="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-zinc-500">Legal</p>
                        <nav aria-label="Legal">
                            <ul className="flex flex-col gap-1.5">
                                {legalLinks.map((item) => (
                                    <li key={item.label}>
                                        <Link href={item.href} className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">{item.label}</Link>
                                    </li>
                                ))}
                            </ul>
                        </nav>
                    </div>

                    {/* Account -->
                    {user ? (
                        <div className="flex flex-col gap-3">
                            <p className="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-zinc-500">Account</p>
                            <nav aria-label="Account">
                                <ul className="flex flex-col gap-1.5">
                                    <li><Link href="/account/dashboard" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">My Account</Link></li>
                                    <li><Link href="/account/orders" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">My Orders</Link></li>
                                    <li><Link href="/wishlist" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">Wishlist</Link></li>
                                    <li><Link href="/account/addresses" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">Saved Addresses</Link></li>
                                </ul>
                            </nav>
                        </div>
                    ) : (
                        <div className="flex flex-col gap-3">
                            <p className="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-zinc-500">Account</p>
                            <nav aria-label="Account">
                                <ul className="flex flex-col gap-1.5">
                                    <li><Link href="/login" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">Sign in</Link></li>
                                    <li><Link href="/register" className="text-sm text-slate-600 transition hover:text-accent dark:text-zinc-400 dark:hover:text-accent">Create an account</Link></li>
                                </ul>
                            </nav>
                        </div>
                    )}

                    {/* Newsletter */}
                    <div className="flex flex-col gap-3">
                        <p className="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-zinc-500">Newsletter</p>
                        <form className="flex gap-2">
                            <input
                                type="email"
                                placeholder="Enter email"
                                className="flex-1 bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-sm outline-none dark:bg-zinc-900 dark:border-zinc-700 dark:text-slate-100"
                            />
                            <button type="submit" className="bg-accent px-4 py-2 text-xs font-bold text-slate-950 rounded-lg transition hover:bg-accent/90">
                                Subscribe
                            </button>
                        </form>
                    </div>
                </div>

                {/* Bottom section */}
                <div className="mt-8 pt-8 border-t border-slate-200 dark:border-zinc-800">
                    <div className="flex flex-col sm:flex-row justify-between gap-4 px-2 py-4 text-xs text-slate-500 dark:text-zinc-400">
                        <p className="sm:text-right">© {new Date().getFullYear()} {brandName}. All rights reserved.</p>
                        <div className="flex flex-wrap items-center gap-4 sm:gap-6">
                            <span className='flex items-center gap-1.5 text-warning'>
                                <ShoppingBag aria-hidden="true" className="size-3" /> Secure checkout
                            </span>
                            <span className='flex items-center gap-1.5 text-warning'>
                                <MapPin aria-hidden="true" className="size-3" /> Delivery across India
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    );
}
