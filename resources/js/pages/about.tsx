import { Head, Link } from '@inertiajs/react';
import { ArrowRight, BadgeCheck, PackageCheck, ShieldCheck, Truck } from 'lucide-react';
import { index as productsIndex } from '@/routes/products';
import { contact } from '@/routes';

type AboutSection = {
    heading: string;
    paragraphs: string[];
};

type AboutContent = {
    title: string;
    description: string;
    sections: AboutSection[];
};

const promises = [
    { icon: BadgeCheck, title: 'Clear pricing', text: 'Every total is recalculated on our servers before an order is accepted.' },
    { icon: PackageCheck, title: 'Visible stock', text: 'Availability is checked when you add to cart and again at checkout.' },
    { icon: Truck, title: 'Reliable delivery', text: 'Orders are prepared and handed to delivery partners with tracking updates.' },
    { icon: ShieldCheck, title: 'Secure account', text: 'Your profile, addresses and order history stay protected in one place.' },
];

export default function About({ content }: { content: AboutContent }) {
    return (
        <>
            <Head title={content.title} />
            <main className="bg-background text-foreground">
                <section className="border-b border-border bg-card">
                    <div className="container-site grid gap-8 py-10 sm:py-12 lg:grid-cols-[minmax(0,1fr)_180px] lg:items-end">
                        <div>
                            <p className="text-[11px] font-semibold uppercase tracking-[0.08em] text-primary">About the store</p>
                            <h1 className="mt-3 max-w-3xl font-heading text-3xl font-semibold leading-[1.1] tracking-[-0.02em] text-foreground">{content.title}</h1>
                            <p className="mt-4 max-w-2xl text-base leading-7 text-muted-foreground">{content.description}</p>
                            <div className="mt-6 flex flex-wrap gap-3">
                                <Link
                                    href={productsIndex.url()}
                                    className="inline-flex h-10 items-center justify-center gap-2 rounded-sm bg-primary px-5 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                >
                                    Browse products <ArrowRight aria-hidden="true" className="size-4" />
                                </Link>
                                <Link
                                    href={contact.url()}
                                    className="inline-flex h-10 items-center justify-center gap-2 rounded-sm border border-border bg-transparent px-5 text-sm font-semibold text-foreground transition-colors hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                >
                                    Contact support
                                </Link>
                            </div>
                        </div>

                        <div className="k-cut relative hidden size-40 place-items-center border border-border bg-background lg:grid" aria-hidden="true">
                            <span className="font-heading text-6xl font-bold tracking-[-0.04em] text-primary">K</span>
                        </div>
                    </div>
                </section>

                <section className="container-site py-8 sm:py-10">
                    <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        {promises.map((promise) => (
                            <div key={promise.title} className="rounded-sm border border-border bg-card p-5">
                                <span className="flex size-10 items-center justify-center rounded-sm border border-border bg-background text-primary">
                                    <promise.icon aria-hidden="true" className="size-5" />
                                </span>
                                <h2 className="mt-4 font-heading text-sm font-semibold text-foreground">{promise.title}</h2>
                                <p className="mt-2 text-sm leading-6 text-muted-foreground">{promise.text}</p>
                            </div>
                        ))}
                    </div>

                    <div className="mt-8 grid gap-6 border-t border-border pt-8 lg:grid-cols-[280px_minmax(0,1fr)] lg:items-start">
                        <div>
                            <h2 className="font-heading text-2xl font-semibold tracking-[-0.01em] text-foreground">How we work</h2>
                            <p className="mt-3 text-sm leading-6 text-muted-foreground">
                                A straightforward storefront backed by real inventory checks, server-side totals and order records you can review at any time.
                            </p>
                        </div>
                        <div className="overflow-hidden rounded-sm border border-border bg-card">
                            {content.sections.map((section) => (
                                <section key={section.heading} className="grid gap-3 border-b border-border p-5 last:border-b-0 sm:grid-cols-[200px_minmax(0,1fr)] sm:p-6">
                                    <h3 className="text-[11px] font-semibold uppercase tracking-[0.08em] text-muted-foreground">{section.heading}</h3>
                                    <div className="space-y-2">
                                        {section.paragraphs.map((paragraph) => (
                                            <p key={paragraph} className="text-sm leading-7 text-muted-foreground">{paragraph}</p>
                                        ))}
                                    </div>
                                </section>
                            ))}
                        </div>
                    </div>
                </section>
            </main>
        </>
    );
}
