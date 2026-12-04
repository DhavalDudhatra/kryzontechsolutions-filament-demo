import { isValidElement } from 'react';
import { cn } from '@/lib/utils';

type IconComponent = React.ComponentType<{ className?: string; 'aria-hidden'?: boolean | 'true' | 'false' }>;

type BenefitItemProps = {
    icon?: React.ReactNode | IconComponent;
    Icon?: IconComponent;
    title: string;
    description?: React.ReactNode;
    copy?: React.ReactNode;
    subtitle?: React.ReactNode;
    text?: React.ReactNode;
    line?: React.ReactNode;
    children?: React.ReactNode;
    className?: string;
};

export default function BenefitItem({
    icon,
    Icon,
    title,
    description,
    copy,
    subtitle,
    text,
    line,
    children,
    className,
}: BenefitItemProps) {
    const lineContent = description ?? copy ?? subtitle ?? text ?? line ?? children;
    const iconIsElement = isValidElement(icon);
    const iconIsComponent =
        !iconIsElement &&
        (typeof icon === 'function' ||
            (typeof icon === 'object' && icon !== null && '$$typeof' in icon));
    const IconComponent = (iconIsComponent ? icon : Icon) as IconComponent | undefined;
    const iconNode = IconComponent ? (
        <IconComponent aria-hidden className="size-[18px] text-primary" />
    ) : (
        (icon as React.ReactNode)
    );

    return (
        <div className={cn('flex items-start gap-3', className)}>
            <span className="flex size-9 shrink-0 items-center justify-center rounded-sm border border-border bg-card text-primary">
                {iconNode}
            </span>
            <div className="min-w-0">
                <p className="text-sm font-semibold text-foreground">{title}</p>
                {lineContent && <p className="mt-0.5 text-xs leading-5 text-muted-foreground">{lineContent}</p>}
            </div>
        </div>
    );
}

export { BenefitItem, type BenefitItemProps };
