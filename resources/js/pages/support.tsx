import { Head, Link } from '@inertiajs/react';
import { ArrowRight, BookOpenText, LifeBuoy, MessageCircle } from 'lucide-react';

export default function Support() {
    return (
        <>
            <Head title="Support" />
            <main className="bg-background text-foreground">
                <section className="border-b border-border bg-card">
                    <div className="container-site py-10 sm:py-12">
                        <div className="grid gap-8 lg:grid-cols-[minmax(0,1fr)_400px] lg:items-center">
                            <div>
                                <span className="flex size-12 items-center justify-center rounded-sm border border-border bg-background text-primary">
                                    <LifeBuoy className="size-6" aria-hidden="true" />
                                </span>
                                <h1 className="mt-5 max-w-2xl font-heading text-3xl font-semibold leading-[1.1] tracking-[-0.02em] text-foreground">
                                    How can we help?
                                </h1>
                                <p className="mt-4 max-w-2xl text-base leading-7 text-muted-foreground">
                                    Find quick answers in our FAQs or contact the support team for order, product, and delivery assistance.
                                </p>
                            </div>

                            <div className="grid gap-3">
                                <Link
                                    href="/faqs"
                                    className="group flex items-center justify-between gap-4 rounded-sm bg-primary p-4 text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                >
                                    <span className="inline-flex items-center gap-3 text-sm font-semibold">
                                        <span className="flex size-9 items-center justify-center rounded-sm bg-primary-foreground/10">
                                            <BookOpenText className="size-4" aria-hidden="true" />
                                        </span>
                                        Browse FAQs
                                    </span>
                                    <ArrowRight className="size-4 transition-transform group-hover:translate-x-0.5" aria-hidden="true" />
                                </Link>
                                <Link
                                    href="/contact"
                                    className="group flex items-center justify-between gap-4 rounded-sm border border-border bg-background p-4 text-foreground transition-colors hover:border-primary/40 hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                >
                                    <span className="inline-flex items-center gap-3 text-sm font-semibold">
                                        <span className="flex size-9 items-center justify-center rounded-sm border border-border bg-card text-primary">
                                            <MessageCircle className="size-4" aria-hidden="true" />
                                        </span>
                                        Contact support
                                    </span>
                                    <ArrowRight className="size-4 text-muted-foreground transition-transform group-hover:translate-x-0.5" aria-hidden="true" />
                                </Link>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </>
    );
}
