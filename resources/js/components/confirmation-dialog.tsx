import React, { useState } from 'react';
import {
    AlertCircle,
    CheckCircle,
    Shield,
    TrendingUp,
    Users,
    Loader2,
} from 'lucide-react';
import { useToast } from '@/hooks/use-toast';

type ConfirmationDialogProps = {
    title: string;
    description: string;
    confirmText?: string;
    cancelText?: string;
    onConfirm: () => void;
    onCancel?: () => void;
    variant?: 'destructive' | 'warning' | 'info';
    showLoader?: boolean;
};

export function ConfirmationDialog({
    title,
    description,
    confirmText = 'Confirm',
    cancelText = 'Cancel',
    onConfirm,
    onCancel,
    variant = 'destructive',
    showLoader = false,
}: ConfirmationDialogProps) {
    const [isOpen, setIsOpen] = useState(false);
    const { showToast } = useToast();

    const handleConfirm = () => {
        setIsOpen(false);
        onConfirm();
        
        // Show success toast after confirmation
        showToast({
            title: 'Action Completed',
            description: title.toLowerCase(),
            variant: 'success',
        });
    };

    const handleCancel = () => {
        setIsOpen(false);
        if (onCancel) onCancel();
    };

    return (
        <div>
            {/* Hidden trigger - handled via click outside or programmatic */}
            <div className='fixed inset-0 z-50 hidden' id='confirm-dialog-trigger' />
            
            {/* Modal Overlay */}
            {isOpen && (
                <div 
                    className={`fixed inset-0 z-50 flex items-center justify-center 
                        bg-black/60 backdrop-blur-sm transition-opacity`}
                    onClick={handleCancel}
                >
                    {/* Modal Container */}
                    <div 
                        className={`bg-white rounded-lg border-border px-6 py-8 shadow-lg max-w-sm 
                            transform scale-100 transition-all 
                            ${variant === 'destructive' ? 'bg-red-50 border-red-200' : ''}`}
                    >
                        {/* Icon */}
                        <div className='mx-auto mb-4' style={{ width: '32px', height: '32px' }}>
                            {variant === 'destructive' ? (
                                <Shield className='size-6 text-red-500' />
                            ) : (
                                <CheckCircle className='size-6 text-green-500' />
                            )}
                        </div>

                        {/* Title */}
                        <h3 className='text-lg font-medium text-text-foreground mb-2'>{title}</h3>

                        {/* Description */}
                        <p className='text-sm text-text-muted-foreground mb-6 line-height-relaxed'>{description}</p>

                        {/* Actions */}
                        <div className='flex gap-3 justify-end'>
                            {/* Cancel Button */}
                            <button
                                onClick={handleCancel}
                                className=`flex-1 rounded-md border border-border px-4 py-2 text-sm font-medium text-text-foreground 
                                    hover:bg-slate-100 dark:hover:bg-zinc-800 focus:outline-none 
                                    focus:ring-2 focus:ring-border transition-colors ${variant !== 'destructive' ? '' : 'text-red-600'}`}
                            >
                                {cancelText}
                            </button>

                            {/* Confirm Button */}
                            <button
                                onClick={handleConfirm}
                                className=`rounded-md px-4 py-2 text-sm font-medium text-white 
                                    bg-accent hover:bg-accent/90 focus:outline-none 
                                    focus:ring-2 focus:ring-accent/20 transition-colors ${showLoader ? 'opacity-60 pointer-events-none' : ''}`
                                disabled={showLoader}
                            >
                                {showLoader ? <Loader2 className='size-4 me-2' /> : confirmText}
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}