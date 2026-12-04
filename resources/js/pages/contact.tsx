import { Head, Link } from '@inertiajs/react';
import { Mail, MapPin, MessageCircle, Phone } from 'lucide-react';

type ContactDetails = {
    email: string | null;
    phone: string | null;
    address: string | null;
};

const cardClass =
    'rounded-sm border border-border bg-card p-5 transition-colors hover:border-primary/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring';

export default function Contact({ contact }: { contact: ContactDetails }) {
    const hasDetails = Boolean(contact.email || contact.phone || contact.address);

    return (
        <>
            <Head title="Contact us" />
            <main className="bg-background text-foreground">
                <section className="border-b border-border bg-card">
                    <div className="container-site py-8 sm:py-10">
                        <p className="text-[11px] font-semibold uppercase tracking-[0.08em] text-primary">
                            We are here to help
                        </p>
                        <h1 className="mt-3 font-heading text-3xl font-semibold leading-[1.1] tracking-[-0.02em] text-foreground">
                            Contact us
                        </h1>
                        <p className="mt-3 max-w-2xl text-base leading-7 text-muted-foreground">
                            Questions about an order, product availability, or delivery? Reach our team and we will get
                            back to you as soon as possible.
                        </p>
                    </div>
                </section>

                <section className="container-site py-8 sm:py-10">
                    {hasDetails ? (
                        <div className="grid gap-4 sm:grid-cols-3">
                            {contact.email ? (
                                <a href={`mailto:${contact.email}`} className={cardClass}>
                                    <span className="flex size-10 items-center justify-center rounded-sm border border-border bg-background text-primary">
                                        <Mail className="size-5" aria-hidden="true" />
                                    </span>
                                    <h2 className="mt-4 font-heading text-sm font-semibold text-foreground">Email</h2>
                                    <p className="mt-1.5 break-words text-sm text-muted-foreground">
                                        {contact.email}
                                    </p>
                                </a>
                            ) : null}

                            {contact.phone ? (
                                <a href={`tel:${contact.phone}`} className={cardClass}>
                                    <span className="flex size-10 items-center justify-center rounded-sm border border-border bg-background text-primary">
                                        <Phone className="size-5" aria-hidden="true" />
                                    </span>
                                    <h2 className="mt-4 font-heading text-sm font-semibold text-foreground">Phone</h2>
                                    <p className="mt-1.5 text-sm text-muted-foreground">{contact.phone}</p>
                                </a>
                            ) : null}

                            {contact.address ? (
                                <div className={cardClass}>
                                    <span className="flex size-10 items-center justify-center rounded-sm border border-border bg-background text-primary">
                                        <MapPin className="size-5" aria-hidden="true" />
                                    </span>
                                    <h2 className="mt-4 font-heading text-sm font-semibold text-foreground">Office</h2>
                                    <p className="mt-1.5 whitespace-pre-line text-sm leading-6 text-muted-foreground">
                                        {contact.address}
                                    </p>
                                </div>
                            ) : null}
                        </div>
                    ) : (
                        <div className="rounded-sm border border-border bg-card p-5 sm:p-6">
                            <span className="flex size-10 items-center justify-center rounded-sm border border-border bg-background text-primary">
                                <MessageCircle className="size-5" aria-hidden="true" />
                            </span>
                            <h2 className="mt-4 font-heading text-lg font-semibold text-foreground">
                                Contact details are being updated
                            </h2>
                            <p className="mt-2 max-w-2xl text-sm leading-6 text-muted-foreground">
                                Our team can still help with orders, returns and product questions. Open a support
                                request or check the frequently asked questions while the contact details are
                                finalised.
                            </p>
                            <div className="mt-5 flex flex-wrap gap-3">
                                <Link
                                    href="/support"
                                    className="inline-flex h-10 items-center justify-center rounded-sm bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                >
                                    Contact support
                                </Link>
                                <Link
                                    href="/faqs"
                                    className="inline-flex h-10 items-center justify-center rounded-sm border border-border bg-transparent px-4 text-sm font-semibold text-foreground transition-colors hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                                >
                                    Read FAQs
                                </Link>
                            </div>
                        </div>
                    )}
                </section>
            </main>
        </>
    );
}
