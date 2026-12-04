import React from 'react';
import {
    Loader2,
    AlertCircle,
    CheckCircle,
    Info,
    FileText,
    TrendingUp,
    Users,
    Folder,
    Settings,
    Shield,
    File,
    Calendar,
    MessageCircle,
    Mail,
    LayoutDashboard,
    UsersRound,
    Settings as SettingsIcon,
    LogOut,
    Loader,
} from 'lucide-react';

type EmptyStateIcon = 
    | 'products'
    | 'customers' 
    | 'orders'
    | 'inventory'
    | 'suppliers'
    | 'reporting'
    | 'settings'
    | 'none';

type EmptyStateProps = {
    type?: EmptyStateIcon;
    title?: string;
    description?: string;
    ctaText?: string;
    ctaAction?: () => void;
    showCTA?: boolean;
};

export function EmptyState({ 
    type = 'none', 
    title, 
    description, 
    ctaText, 
    ctaAction, 
    showCTA = true 
}: EmptyStateProps) {
    // Map types to icons and messages
    const stateMap: Record<EmptyStateIcon, { icon: React.ComponentType; title: string; description: string }> = {
        products: {
            icon: <Box className='size-6 mb-3 text-slate-400' />,
            title: 'No Products Found',
            description: 'Add your first product to start selling. Click the button below to add a product.',
        },
        customers: {
            icon: <UsersRound className='size-6 mb-3 text-slate-400' />,
            title: 'No Customers Found',
            description: 'Add customers to track orders and manage relationships.',
        },
        orders: {
            icon: <TrendingUp className='size-6 mb-3 text-slate-400' />,
            title: 'No Orders Yet',
            description: 'Orders will appear here as customers make purchases.',
        },
        inventory: {
            icon: <Box className='size-6 mb-3 text-slate-400' />,
            title: 'No Inventory Items',
            description: 'Add products with stock levels to manage inventory.',
        },
        suppliers: {
            icon: <Users className='size-6 mb-3 text-slate-400' />,
            title: 'No Suppliers Found',
            description: 'Add suppliers to manage your supply chain.',
        },
        reporting: {
            icon: <Clipboard className='size-6 mb-3 text-slate-400' />,
            title: 'No Reports Yet',
            description: 'Generate sales reports, revenue analysis, and export data.',
        },
        settings: {
            icon: <SettingsIcon className='size-6 mb-3 text-slate-400' />,
            title: 'No Settings Configured',
            description: 'Configure general settings, shipping, taxes, and payment gateways.',
        },
        none: {
            icon: <Loader2 className='size-6 mb-3 animate-spin text-slate-400' />,
            title: 'Loading...',
            description: 'Data is being loaded. Please wait.',
        },
    };

    const state = stateMap[type] || stateMap.none;

    return (
        <div className='col-span-full py-8 text-center'>
            <div className='max-w-md mx-auto'>
                {state.icon}
                <h3 className='mt-4 text-xl font-medium text-text-muted-foreground'>{title || state.title}</h3>
                <p className='mt-2 text-text-muted-foreground'>{description || state.description}</p>
                {showCTA && ctaText && ctaAction && (
                    <button
                        onClick={ctaAction}
                        className='mt-4 inline-flex rounded-md bg-accent px-4 py-2 text-sm font-medium text-accent-foreground hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-accent/20'
                    >
                        {ctaText}
                    </button>
                )}
            </div>
        </div>
    );
}