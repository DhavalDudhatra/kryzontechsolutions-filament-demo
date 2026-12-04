import { Link } from '@inertiajs/react';
import { checkout, cart as cartRoute } from '@/routes';
import { useCart } from '@/hooks/use-cart';
import { formatCurrency } from '@/lib/format';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetFooter,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';
import { Minus, Plus, ShoppingBag, Trash2 } from 'lucide-react';
import EmptyState from '@/components/empty-state';

export default function CartDrawer({
    open,
    onOpenChange,
    freeDeliveryThreshold = 500,
}: {
    open: boolean;
    onOpenChange: (open: boolean) => void;
    freeDeliveryThreshold?: number;
}) {
    const { items, update, remove, subtotal, count } = useCart();
    const remaining = Math.max(0, freeDeliveryThreshold - subtotal);
    const checkoutUrl = checkout.url({
        query: {
            cart: JSON.stringify(items.map((item) => ({ product_id: item.id, quantity: item.quantity }))),
        },
    });

    return (
        <Sheet open={open} onOpenChange={onOpenChange}>
            <SheetContent side="right" className="w-full gap-0 p-0 shadow-none sm:max-w-md">
                <SheetHeader className="border-b border-border p-4">
                    <SheetTitle className="flex items-center gap-2 text-base font-semibold text-foreground">
                        <ShoppingBag aria-hidden="true" className="size-5" />
                        Your cart
                        <span className="text-sm font-normal text-muted-foreground">({count})</span>
                    </SheetTitle>
                    <SheetDescription className="text-sm text-muted-foreground">
                        {items.length === 0
                            ? 'Your cart is waiting for something good.'
                            : remaining > 0
                              ? `Add ${formatCurrency(remaining)} more for free delivery.`
                              : 'You unlocked free delivery.'}
                    </SheetDescription>
                </SheetHeader>

                {items.length === 0 ? (
                    <div className="flex flex-1 items-center justify-center px-4 py-8">
                        <EmptyState
                            icon={<ShoppingBag aria-hidden="true" className="size-7" />}
                            title="Your cart is empty"
                            description="Browse the catalog and add your favourites."
                            actionLabel="View cart page"
                            actionHref={cartRoute.url()}
                            onAction={() => onOpenChange(false)}
                        />
                    </div>
                ) : (
                    <>
                        <div className="flex-1 divide-y divide-border overflow-y-auto px-4">
                            {items.map((item) => (
                                <div key={item.id} className="flex gap-3 py-4">
                                    <img
                                        src={item.image || '/no-image.jpeg'}
                                        alt={item.name}
                                        className="size-16 shrink-0 rounded-md bg-card object-contain p-1"
                                    />
                                    <div className="min-w-0 flex-1">
                                        <p className="line-clamp-2 text-sm font-medium text-foreground">{item.name}</p>
                                        <p className="mt-1 text-sm font-semibold tabular-nums text-foreground">
                                            {formatCurrency(item.price)}
                                        </p>
                                        <div className="mt-2 flex items-center gap-2">
                                            <button
                                                type="button"
                                                aria-label={`Decrease ${item.name} quantity`}
                                                onClick={() => update(item.id, item.quantity - 1)}
                                                className="rounded-md border border-border p-1 transition-colors hover:bg-muted"
                                            >
                                                <Minus aria-hidden="true" className="size-3.5" />
                                            </button>
                                            <span className="w-6 text-center text-sm font-medium tabular-nums text-foreground">
                                                {item.quantity}
                                            </span>
                                            <button
                                                type="button"
                                                aria-label={`Increase ${item.name} quantity`}
                                                onClick={() => update(item.id, item.quantity + 1)}
                                                className="rounded-md border border-border p-1 transition-colors hover:bg-muted"
                                            >
                                                <Plus aria-hidden="true" className="size-3.5" />
                                            </button>
                                            <button
                                                type="button"
                                                aria-label={`Remove ${item.name}`}
                                                onClick={() => remove(item.id)}
                                                className="ml-auto rounded-md p-1.5 text-muted-foreground transition-colors hover:text-foreground"
                                            >
                                                <Trash2 aria-hidden="true" className="size-4" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                        <SheetFooter className="border-t border-border p-4">
                            <div className="flex items-center justify-between text-sm">
                                <span className="text-muted-foreground">Subtotal</span>
                                <span className="text-lg font-bold tabular-nums text-foreground">{formatCurrency(subtotal)}</span>
                            </div>
                            <Link
                                href={checkoutUrl}
                                onClick={() => onOpenChange(false)}
                                className="inline-flex h-10 w-full items-center justify-center rounded-md bg-accent px-4 text-sm font-semibold text-accent-foreground transition-colors hover:bg-accent/90"
                            >
                                Proceed to checkout
                            </Link>
                            <Link
                                href={cartRoute.url()}
                                onClick={() => onOpenChange(false)}
                                className="text-center text-sm font-medium text-muted-foreground transition-colors hover:text-foreground hover:underline"
                            >
                                Open full cart
                            </Link>
                        </SheetFooter>
                    </>
                )}
            </SheetContent>
        </Sheet>
    );
}