import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetFooter,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { cn } from '@/lib/utils';

type DrawerProps = {
    open?: boolean;
    onOpenChange?: (open: boolean) => void;
    trigger?: React.ReactNode;
    side?: 'top' | 'right' | 'bottom' | 'left';
    title: string;
    description?: string;
    footer?: React.ReactNode;
    className?: string;
    children: React.ReactNode;
};

export default function Drawer({
    open,
    onOpenChange,
    trigger,
    side = 'right',
    title,
    description,
    footer,
    className,
    children,
}: DrawerProps) {
    return (
        <Sheet open={open} onOpenChange={onOpenChange}>
            {trigger && <SheetTrigger asChild>{trigger}</SheetTrigger>}
            <SheetContent side={side} className={cn('gap-0 border-border bg-card p-0 shadow-none sm:max-w-md', className)}>
                <SheetHeader className="border-b border-border p-4">
                    <SheetTitle className="text-base font-semibold text-foreground">{title}</SheetTitle>
                    {description && <SheetDescription className="text-sm text-muted-foreground">{description}</SheetDescription>}
                </SheetHeader>
                <div className="min-h-0 flex-1 overflow-y-auto p-4 text-sm text-foreground">{children}</div>
                {footer && <SheetFooter className="border-t border-border p-4">{footer}</SheetFooter>}
            </SheetContent>
        </Sheet>
    );
}