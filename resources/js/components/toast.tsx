import { X, CheckCircle2, XCircle, Info } from 'lucide-react';
import { cn } from '@/lib/utils';

type ToastVariant = 'success' | 'error' | 'info';

type ToastProps = {
    variant?: ToastVariant;
    title?: string;
    description?: string;
    children?: React.ReactNode;
    onClose?: () => void;
    className?: string;
};

const variantStyles: Record<ToastVariant, string> = {
    success: 'border-success/20 bg-success/10 text-success',
    error: 'border-error/20 bg-error/10 text-error',
    info: 'border-primary/20 bg-primary/10 text-primary',
};

const variantIcons: Record<ToastVariant, React.ReactNode> = {
    success: <CheckCircle2 aria-hidden="true" className="size-4" />,
    error: <XCircle aria-hidden="true" className="size-4" />,
    info: <Info aria-hidden="true" className="size-4" />,
};

function Toast({ variant = 'info', title, description, children, onClose, className }: ToastProps) {
    return (
        <div
            role={variant === 'error' ? 'alert' : 'status'}
            className={cn(
                'flex w-full max-w-sm items-start gap-3 rounded-md border p-4 shadow-none',
                variantStyles[variant],
                className,
            )}
        >
            <span className="mt-0.5 flex size-4 shrink-0 items-center justify-center rounded-full bg-current/10 font-semibold">
                {variantIcons[variant]}
            </span>
            <div className="min-w-0 flex-1">
                {title && <p className="text-sm font-semibold">{title}</p>}
                {description && <p className="mt-0.5 text-sm opacity-90">{description}</p>}
                {children}
            </div>
            {onClose && (
                <button
                    type="button"
                    onClick={onClose}
                    aria-label="Dismiss notification"
                    className="rounded-md p-1 opacity-70 transition-opacity hover:opacity-100"
                >
                    <X aria-hidden="true" className="size-4" />
                </button>
            )}
        </div>
    );
}

export { Toast, type ToastProps, type ToastVariant };
export default Toast;