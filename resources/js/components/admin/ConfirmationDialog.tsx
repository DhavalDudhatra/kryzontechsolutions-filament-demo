import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription, DialogFooter, DialogCancel, DialogConfirm } from '@filament/react';
import { XMark, CheckCircle, Loader2, Trash, Shield, WarningTriangle } from 'lucide-react';
import { useState } from 'react';
import { useToast } from '@filament/ui';

type ConfirmationDialogProps = {
    isOpen: boolean;
    onClose: () => void;
    title: string;
    description: string;
    variant?: 'destructive' | 'warning' | 'info';
    confirmLabel?: string;
    cancelLabel?: string;
    onConfirm?: () => Promise<void> | void;
    confirmColor?: 'destructive' | 'primary' | 'default';
};

export function ConfirmationDialog({
    isOpen,
    onClose,
    title,
    description,
    variant = 'destructive',
    confirmLabel = 'Delete',
    cancelLabel = 'Cancel',
    onConfirm,
    confirmColor = 'destructive',
}: ConfirmationDialogProps) {
    const { createToast } = useToast();

    const handleConfirm = async () => {
        if (onConfirm) {
            await onConfirm();
        }

        // Show success toast
        const toast = createToast({
            title: 'Success',
            description: 'Action completed successfully.',
            icon: 'heroicon-s-check-circle',
            variant: 'default',
            action: {
                label: 'Undo',
                onClick: () => {
                    // Handle undo
                },
            },
        });

        onClose();
    };

    return (
        <Dialog open={isOpen} onClose={onClose} className="bg-card bg-opacity-100">
            <DialogContent className="p-6 sm:p-8 max-w-md">
                <DialogHeader>
                    <DialogTitle className="text-lg font-medium">
                        {title}
                    </DialogTitle>
                    {variant === 'destructive' && (
                        <DialogDescription className="mt-1 text-sm text-destructive">
                            {description}
                        </DialogDescription>
                    )}
                    {variant === 'warning' && (
                        <DialogDescription className="mt-1 text-sm text-warning">
                            {description}
                        </DialogDescription>
                    )}
                    {variant === 'info' && (
                        <DialogDescription className="mt-1 text-sm text-primary">
                            {description}
                        </DialogDescription>
                    )}
                </DialogHeader>

                <DialogFooter className="justify-end pt-4">
                    <DialogCancel onClick={onClose} className="px-4 py-2 rounded-lg border border-border hover:bg-accent/10 text-sm font-medium transition-colors">
                        {cancelLabel}
                    </DialogCancel>

                    <DialogConfirm
                        onClick={handleConfirm}
                        disabled={!!onConfirm && !handleConfirm}
                        className={`px-4 py-2 rounded-lg font-medium transition-colors ${confirmColor === 'destructive' ? 'bg-destructive text-destructive-foreground' : 'bg-primary text-primary-foreground'}}>
                        {confirmLabel}
                    </DialogConfirm>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}