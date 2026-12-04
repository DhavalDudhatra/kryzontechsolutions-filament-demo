import { ArrowRight } from 'lucide-react';
import { Link } from '@inertiajs/react';

type SectionTitleProps = {
    eyebrow?: string;
    title: string;
    description?: string;
    viewAllHref?: string;
    viewAllLabel?: string;
};

export default function SectionTitle({
    eyebrow,
    title,
    description,
    viewAllHref,
    viewAllLabel = 'View all',
}: SectionTitleProps) {
    return (
        <section className="mb-8">
            {eyebrow && (
                <p className="text-[10px] font-semibold uppercase tracking-[0.12em] text-brand-accent mb-1">
                    {eyebrow}
                </p>
            )}

            <h2 className="font-heading text-[20px] font-semibold leading-[1.3] tracking-[-0.01em] text-text-primary">
                {title}
            </h2>

            {description && (
                <p className="mt-1 text-[13px] text-text-muted leading-relaxed">
                    {description}
                </p>
            )}

            {viewAllHref && (
                <div className="mt-3">
                    <Link
                        href={viewAllHref}
                        className="inline-flex items-center gap-1 text-xs font-semibold text-brand-accent hover:underline transition-colors"
                    >
                        {viewAllLabel} <ArrowRight className="size-4" aria-hidden="true" />
                    </Link>
                </div>
            )}
        </section>
    );
}

export { SectionTitle, type SectionTitleProps };
