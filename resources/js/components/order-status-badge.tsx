import { cn } from '@/lib/utils';

const statusStyles: Record<string, string> = {
    pending: 'bg-surface-muted text-warning dark:bg-surface/15 dark:text-muted',
    processing: 'bg-sky-100 text-sky-800 dark:bg-sky-500/15 dark:text-sky-300',
    completed: 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300',
    cancelled: 'bg-rose-100 text-rose-800 dark:bg-rose-500/15 dark:text-rose-300',
};

export default function OrderStatusBadge({
    status,
    label,
    className,
}: {
    status: string;
    label: string;
    className?: string;
}) {
    return (
        <span
            className={cn(
                'inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide',
                statusStyles[status] ?? 'bg-slate-100 text-slate-700 dark:bg-zinc-800 dark:text-zinc-300',
                className,
            )}
        >
            {label}
        </span>
    );
}
