import { AlertCircle, Star, Tag } from 'lucide-react';
import { cn } from '@/lib/utils';

type BadgePremiumProps = {
    type: 'discount' | 'new' | 'bestseller' | 'low_stock';
    text?: string;
    percentage?: number;
};

export default function BadgePremium({ type, text, percentage }: BadgePremiumProps) {
    const variants = {
        discount: {
            bg: 'bg-brand-accent/10',
            border: 'border-brand-accent/20',
            text: 'text-brand-accent',
            icon: 'Tag',
        },
        new: {
            bg: 'bg-surface-secondary/50',
            border: 'border-brand-accent/20',
            text: 'text-brand-accent',
            icon: 'Tag',
        },
        bestseller: {
            bg: 'bg-brand-primary/10',
            border: 'border-brand-primary/20',
            text: 'text-brand-primary',
            icon: 'Star',
        },
        low_stock: {
            bg: 'bg-danger/10',
            border: 'border-danger/20',
            text: 'text-danger',
            icon: 'AlertCircle',
        },
    };

    const variant = variants[type];
    const IconComponent = variant.icon === 'Star' ? Star : variant.icon === 'AlertCircle' ? AlertCircle : Tag;

    const percentageText = percentage ? `${percentage}% off` : '';

    return (
        <span className={cn(
            `inline-flex items-center gap-1 rounded-sm text-[9px] font-semibold uppercase tracking-[0.08em]`,
            variant.bg,
            variant.border,
            variant.text
        )}>
            <IconComponent
                className="size-3.5 mr-1"
                aria-hidden="true"
            />{text || percentageText}
        </span>
    );
}

export { BadgePremium, type BadgePremiumProps };
