import { useEffect, useMemo, useState } from 'react';

export type CartItem = {
    id: number;
    name: string;
    price: number;
    image: string | null;
    quantity: number;
    stock_quantity: number;
};

const storageKey = 'kryzon-cart';

export function useCart() {
    const [items, setItems] = useState<CartItem[]>([]);
    const [hydrated, setHydrated] = useState(false);

    useEffect(() => {
        const stored = window.localStorage.getItem(storageKey);

        if (stored) {
            try {
                const parsed = JSON.parse(stored) as unknown;

                if (Array.isArray(parsed) && parsed.every((item) => item && typeof item === 'object' && 'id' in item && 'quantity' in item)) {
                    setItems(parsed as CartItem[]);
                }
            } catch {
                window.localStorage.removeItem(storageKey);
            }
        }

        setHydrated(true);
    }, []);

    useEffect(() => {
        const syncCart = (): void => {
            const stored = window.localStorage.getItem(storageKey);

            if (! stored) {
                setItems([]);
                return;
            }

            try {
                const parsed = JSON.parse(stored) as unknown;

                if (Array.isArray(parsed)) {
                    setItems(parsed as CartItem[]);
                }
            } catch {
                window.localStorage.removeItem(storageKey);
                setItems([]);
            }
        };

        window.addEventListener('cart-updated', syncCart);
        window.addEventListener('storage', syncCart);

        return () => {
            window.removeEventListener('cart-updated', syncCart);
            window.removeEventListener('storage', syncCart);
        };
    }, []);

    useEffect(() => {
        if (!hydrated) {
            return;
        }

        window.localStorage.setItem(storageKey, JSON.stringify(items));
        window.dispatchEvent(new CustomEvent('cart-updated'));
    }, [hydrated, items]);

    const add = (product: Omit<CartItem, 'quantity'>, quantity = 1): void => {
        setItems((current) => {
            const existing = current.find((item) => item.id === product.id);

            if (existing) {
                return current.map((item) => item.id === product.id
                    ? { ...item, quantity: Math.min(item.quantity + quantity, item.stock_quantity) }
                    : item);
            }

            return [...current, { ...product, quantity: Math.min(quantity, product.stock_quantity) }];
        });
    };

    const update = (id: number, quantity: number): void => {
        setItems((current) => current
            .map((item) => item.id === id ? { ...item, quantity: Math.max(1, Math.min(quantity, item.stock_quantity)) } : item));
    };

    const remove = (id: number): void => setItems((current) => current.filter((item) => item.id !== id));
    const clear = (): void => setItems([]);
    const replace = (nextItems: CartItem[]): void => setItems(nextItems);
    const count = useMemo(() => items.reduce((total, item) => total + item.quantity, 0), [items]);
    const subtotal = useMemo(() => items.reduce((total, item) => total + item.price * item.quantity, 0), [items]);

    return { items, add, update, remove, clear, replace, hydrated, count, subtotal };
}
