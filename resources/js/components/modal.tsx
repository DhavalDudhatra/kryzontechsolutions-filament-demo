import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { cn } from '@/lib/utils';

type ModalProps = {
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    trigger?: React.ReactNode;
    title: string;
    description?: string;
    footer?: React.ReactNode;
    className?: string;
    children: React.ReactNode;
};

export default function Modal({ open, onOpenChange, trigger, title, description, footer, className, children }: ModalProps) {
    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            {trigger && <DialogTrigger asChild>{trigger}</DialogTrigger>}
            <DialogContent className={cn('rounded-md border-border bg-card p-6 shadow-none sm:max-w-md', className)}>
                <DialogHeader>
                    <DialogTitle className="text-lg font-semibold text-foreground">{title}</DialogTitle>
                    {description && <DialogDescription className="text-sm text-muted-foreground">{description}</DialogDescription>}
                </DialogHeader>
                <div className="text-sm text-foreground">{children}</div>
                {footer && <DialogFooter className="gap-2">{footer}</DialogFooter>}
            </DialogContent>
        </Dialog>
    );
}