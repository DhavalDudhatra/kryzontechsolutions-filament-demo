import { cva, type VariantProps } from 'class-variance-authority';
import * as React from 'react';

import { cn } from '@/lib/utils';

const badgeVariants = cva(
    'inline-flex items-center justify-center rounded-md border px-2 py-0.5 text-[11px] font-medium uppercase tracking-[0.08em]',
    {
        variants: {
            variant: {
                default: 'border-border bg-muted text-muted-foreground',
                success: 'border-success/20 bg-success/10 text-success',
                warning: 'border-warning/20 bg-warning/10 text-warning',
                error: 'border-error/20 bg-error/10 text-error',
                accent: 'border-transparent bg-accent text-accent-foreground',
            },
        },
        defaultVariants: {
            variant: 'default',
        },
    },
);

type BadgeProps = React.ComponentProps<'span'> &
    VariantProps<typeof badgeVariants> & {
        asChild?: boolean;
    };

function Badge({ className, variant, ...props }: BadgeProps) {
    return <span data-slot="badge" className={cn(badgeVariants({ variant, className }))} {...props} />;
}

export { Badge, badgeVariants, type BadgeProps };