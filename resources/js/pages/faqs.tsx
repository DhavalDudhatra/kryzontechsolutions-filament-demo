import { Head, Link } from '@inertiajs/react';
import { ChevronDown, LifeBuoy } from 'lucide-react';

type Faq = {
    category: string;
    question: string;
    answer: string;
};

export default function Faqs({ faqs = [] }: { faqs?: Faq[] }) {
    const categories = Array.from(new Set(faqs.map((faq) => faq.category)));

    return (
        <>
            <Head title="FAQs" />
            <main className="bg-background text-foreground">
                <section className="border-b border-border bg-card">
                    <div className="container-site py-8 sm:py-10">
                        <p className="text-[11px] font-semibold uppercase tracking-[0.08em] text-primary">Customer help</p>
                        <h1 className="mt-3 font-heading text-3xl font-semibold leading-[1.1] tracking-[-0.02em] text-foreground">Frequently asked questions</h1>
                        <p className="mt-3 max-w-2xl text-base leading-7 text-muted-foreground">
                            Answers about orders, delivery, returns, payments and your account. If you still need help, our support team is one message away.
                        </p>
                    </div>
                </section>

                <section className="container-site py-8 sm:py-10">
                    {faqs.length === 0 ? (
                        <div className="rounded-sm border border-border bg-card p-6 text-center sm:p-10">
                            <LifeBuoy aria-hidden="true" className="mx-auto size-8 text-primary" />
                            <h2 className="mt-4 font-heading text-lg font-semibold text-foreground">No questions published yet</h2>
                            <p className="mx-auto mt-2 max-w-md text-sm leading-6 text-muted-foreground">
                                Our support team can still help with an order, delivery or product question.
                            </p>
                            <Link href="/contact" className="mt-5 inline-flex h-10 items-center justify-center rounded-sm bg-primary px-4 text-sm font-semibold text-primary-foreground hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
                                Contact support
                            </Link>
                        </div>
                    ) : (
                    <div className="grid gap-8 lg:grid-cols-[minmax(0,1fr)_320px] lg:items-start">
                        <div className="space-y-8">
                            {categories.map((category) => (
                                <section key={category} aria-labelledby={`faq-${category}`}>
                                    <div className="flex items-center gap-3">
                                        <h2 id={`faq-${category}`} className="font-heading text-lg font-semibold text-foreground">
                                            {category}
                                        </h2>
                                        <span className="h-px flex-1 bg-border" aria-hidden="true" />
                                    </div>
                                    <div className="mt-3 space-y-2">
                                        {faqs
                                            .filter((faq) => faq.category === category)
                                            .map((faq) => (
                                                <details key={faq.question} className="group rounded-sm border border-border bg-card">
                                                    <summary className="flex cursor-pointer list-none items-center justify-between gap-4 p-4 text-sm font-semibold text-foreground transition-colors hover:bg-muted/60">
                                                        {faq.question}
                                                        <ChevronDown aria-hidden="true" className="size-4 shrink-0 text-muted-foreground transition group-open:rotate-180" />
                                                    </summary>
                                                    <p className="border-t border-border px-4 py-3 text-sm leading-7 text-muted-foreground">{faq.answer}</p>
                                                </details>
                                            ))}
                                    </div>
                                </section>
                            ))}
                        </div>

                        <aside className="rounded-sm border border-border bg-card p-5 lg:sticky lg:top-24">
                            <span className="flex size-10 items-center justify-center rounded-sm border border-border bg-background text-primary">
                                <LifeBuoy aria-hidden="true" className="size-5" />
                            </span>
                            <h2 className="mt-4 font-heading text-lg font-semibold text-foreground">Still need help?</h2>
                            <p className="mt-2 text-sm leading-6 text-muted-foreground">
                                Include your order number when contacting support so we can find the order quickly. Never send card numbers, passwords or one-time codes.
                            </p>
                            <Link
                                href="/contact"
                                className="mt-4 inline-flex h-10 items-center justify-center rounded-sm bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                            >
                                Contact support
                            </Link>
                        </aside>
                    </div>
                    )}
                </section>
            </main>
        </>
    );
}
