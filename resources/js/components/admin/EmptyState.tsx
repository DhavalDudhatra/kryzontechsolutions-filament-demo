import { XMark, Information, CheckCircle, Trash, ArrowUpDown, Plus, Eye, Link } from 'lucide-react';
import { Button } from '@filament/react';

type EmptyStateType =
    | 'empty-products'
    | 'empty-orders'
    | 'empty-customers'
    | 'empty-categories'
    | 'empty-nothing';

type EmptyStateProps = {
    type: EmptyStateType;
    title?: string;
    description?: string;
    ctaLabel?: string;
    ctaAction?: () => void;
    showCTA?: boolean;
};

const emptyStateConfigs: Record<EmptyStateType, { title: string; description: string }> = {
    'empty-products': {
        title: 'No Products Found',
        description: 'Start by adding your first product to the catalog. Set up your inventory with images, prices, and stock levels.',
    },
    'empty-orders': {
        title: 'No Orders Found',
        description: 'Orders will appear here as customers make purchases. Track orders, payments, and delivery status.',
    },
    'empty-customers': {
        title: 'No Customers Found',
        description: 'Customer accounts will appear here. Register new customers or invite existing ones to create accounts.',
    },
    'empty-categories': {
        title: 'No Categories Found',
        description: 'Organize products into categories. Add categories to help customers browse your catalog.',
    },
    'empty-nothing': {
        title: 'Nothing Here Yet',
        description: 'Start exploring the admin panel to set up your store.',
    },
};

export function EmptyState({ type, title, description, ctaLabel, ctaAction, showCTA = true }: EmptyStateProps) {
    const config = emptyStateConfigs[type];

    return (
        <div className="flex flex-col items-center py-12 text-center">
            <div className="w-20 h-20 rounded-full bg-secondary/10 flex items-center justify-center mb-6">
                <Information className='size-6 text-secondary' aria-hidden='true' />
            </div>

            <h3 className="text-xl font-medium text-text-foreground mb-2">
                {title || config.title}
            </h3>

            <p className="text-muted-foreground mb-6 max-w-md">
                {description || config.description}
            </p>

            {showCTA && ctaLabel && ctaAction && (
                <div className="mt-6">
                    <Button
                        type="primary"
                        onClick={ctaAction}
                        className="bg-accent text-accent-foreground px-6 py-2 rounded-lg font-medium hover:bg-accent/90 transition-colors"
                    >
                        {ctaLabel}
                    </Button>
                </div>
            )}
        </div>
    );
}