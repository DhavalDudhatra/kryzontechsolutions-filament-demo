import { Link } from '@inertiajs/react';
import BrandMark from '@/components/brand-mark';
import { contact, faqs, home, returnPolicy, shippingPolicy, support, terms } from '@/routes';
import { index as categoriesIndex } from '@/routes/categories';
import { index as productsIndex } from '@/routes/products';

const shopLinks = [
    { label: 'Home', href: home.url() },
    { label: 'Categories', href: categoriesIndex.url() },
    { label: 'All products', href: productsIndex.url() },
    { label: 'New arrivals', href: productsIndex.url({ query: { sort: 'newest' } }) },
];

const helpLinks = [
    { label: 'Contact us', href: contact.url() },
    { label: 'Customer service', href: support.url() },
    { label: 'FAQs', href: faqs.url() },
];

const policyLinks = [
    { label: 'Refund policy', href: returnPolicy.url() },
    { label: 'Terms of service', href: terms.url() },
    { label: 'Shipping policy', href: shippingPolicy.url() },
];

export default function Footer() {
    return (
        <footer
            className="border-t border-border bg-card bg-opacity-80 backdrop-blur-sm"
        >
            <div className="container-site py-8 sm:py-8">
                <div className="grid gap-8 border-b border-border border-opacity-50 pb-8 sm:grid-cols-2 sm:gap-8 lg:grid-cols-[1.3fr_1fr_1fr_1fr]">
                    <div className="flex flex-col items-start">
                        <Link
                            href={home.url()}
                            className="inline-flex min-h-11 items-center rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary"
                            aria-label="KryzonMart home"
                        >
                            <BrandMark className='h-6 w-6' />
                        </Link>
                        <p className="mt-3 max-w-sm text-sm leading-relaxed text-muted-foreground">
                            Thoughtfully chosen essentials, with clear prices and dependable delivery.
                        </p>
                    </div>

                    <FooterColumn title="Shop" links={shopLinks} />
                    <FooterColumn title="Help" links={helpLinks} />
                    <FooterColumn title="Policies" links={policyLinks} />
                </div>

                <div className="pt-5 text-xs text-muted-foreground">
                    <p className="flex flex-col sm:flex-row justify-between items-center">
                        &copy; {new Date().getFullYear()} KryzonMart. All rights reserved.
                        <Link href="/privacy-policy" className="ml-2 text-[var(--km-link)] hover:text-[var(--km-accent)] transition-colors">
                            Privacy
                        </Link>
                        <Link href="/terms-and-conditions" className="ml-2 text-[var(--km-link)] hover:text-[var(--km-accent)] transition-colors">
                            Terms
                        </Link>
                    </p>
                </div>
            </div>
        </footer>
    );
}

function FooterColumn({ title, links }: { title: string; links: { label: string; href: string }[] }) {
    return (
        <div>
            <h2 className="mb-3 text-xs font-semibold uppercase tracking-[0.1em] text-text-muted-foreground">{title}</h2>
            <nav className="grid gap-2" aria-label={title}>
                {links.map((link) => (
                    <Link
                        key={link.label}
                        href={link.href}
                        className="inline-flex min-h-8 items-center rounded-md text-sm text-text-foreground transition-colors hover:text-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        {link.label}
                    </Link>
                ))}
            </nav>
        </div>
    );
}