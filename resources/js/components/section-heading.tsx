import { ArrowRight } from 'lucide-react';
import type { ReactNode } from 'react';
import { Link } from '@inertiajs/react';

type SectionHeadingProps = {
    title: string;
    eyebrow?: string;
    description?: string;
    viewAllLabel?: string;
    viewAllHref?: string;
    children?: ReactNode;
};

export default function SectionHeading({
    title,
    eyebrow,
    description,
    viewAllLabel = 'View all',
    viewAllHref,
    children,
}: SectionHeadingProps) {
    return (
        <div className="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-end sm:justify-between">
            <div className="max-w-2xl">
                {eyebrow && (
                    <p className="text-[11px] font-semibold uppercase tracking-[0.08em] text-primary">
                        {eyebrow}
                    </p>
                )}
                <h2 className="mt-1 font-heading text-[28px] font-semibold leading-[1.15] tracking-[-0.01em] text-foreground">
                    {title}
                </h2>
                {description && <p className="mt-2 text-sm leading-6 text-muted-foreground">{description}</p>}
                {children}
            </div>
            {viewAllHref && (
                <Link
                    href={viewAllHref}
                    className="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-foreground transition-colors hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                >
                    {viewAllLabel}
                    <ArrowRight className="size-4" aria-hidden="true" />
                </Link>
            )}
        </div>
    );
}

export { SectionHeading, type SectionHeadingProps };
