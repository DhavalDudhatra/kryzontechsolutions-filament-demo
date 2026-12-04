import { Head, Link } from '@inertiajs/react';
import { ChevronRight, ShieldCheck } from 'lucide-react';
import { home } from '@/routes';

type LegalSection = {
    heading: string;
    paragraphs: string[];
};

type LegalPage = {
    title: string;
    description: string;
    updated_at?: string;
    sections: LegalSection[];
};

export default function Legal({ page }: { page: LegalPage }) {
    return (
        <>
            <Head title={page.title} />
            <main className="bg-background text-foreground">
                <div className="container-site py-8 sm:py-10">
                    <div className="mx-auto max-w-4xl">
                        <nav aria-label="Breadcrumb" className="flex flex-wrap items-center gap-1.5 text-xs text-muted-foreground">
                            <Link href={home.url()} className="transition-colors hover:text-foreground">Home</Link>
                            <ChevronRight aria-hidden="true" className="size-3.5" />
                            <span className="font-medium text-foreground">{page.title}</span>
                        </nav>

                        <header className="mt-5 border-b border-border pb-6">
                            <div className="flex items-start gap-4">
                                <span className="flex size-11 shrink-0 items-center justify-center rounded-sm border border-border bg-card text-primary">
                                    <ShieldCheck aria-hidden="true" className="size-5" />
                                </span>
                                <div>
                                    <h1 className="font-heading text-3xl font-semibold leading-[1.1] tracking-[-0.02em] text-foreground">{page.title}</h1>
                                    <p className="mt-2 max-w-2xl text-sm leading-6 text-muted-foreground">{page.description}</p>
                                    {page.updated_at ? (
                                        <p className="mt-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-muted-foreground">
                                            Last updated {page.updated_at}
                                        </p>
                                    ) : null}
                                </div>
                            </div>
                        </header>

                        <article className="mt-6 overflow-hidden rounded-sm border border-border bg-card">
                            {page.sections.map((section) => (
                                <section
                                    key={section.heading}
                                    aria-labelledby={`section-${section.heading.replace(/\s+/g, '-').toLowerCase()}`}
                                    className="border-b border-border p-5 last:border-b-0 sm:p-6"
                                >
                                    <h2
                                        id={`section-${section.heading.replace(/\s+/g, '-').toLowerCase()}`}
                                        className="font-heading text-lg font-semibold text-foreground"
                                    >
                                        {section.heading}
                                    </h2>
                                    <div className="mt-2 space-y-3">
                                        {section.paragraphs.map((paragraph) => (
                                            <p key={paragraph} className="text-sm leading-7 text-muted-foreground">
                                                {paragraph}
                                            </p>
                                        ))}
                                    </div>
                                </section>
                            ))}
                        </article>

                        <p className="mt-6 text-center text-xs text-muted-foreground">
                            Questions about this policy? Visit our{' '}
                            <Link href="/contact" className="font-semibold text-primary underline-offset-4 hover:underline">
                                contact page
                            </Link>
                            .
                        </p>
                    </div>
                </div>
            </main>
        </>
    );
}
