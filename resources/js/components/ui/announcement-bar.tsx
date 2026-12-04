import { useState } from 'react';
import { ArrowRight, Search, Shield, Truck, User } from 'lucide-react';

type AnnouncementItem = {
    id: number;
    text: string;
    action?: string;
    actionLabel?: string;
};

type AnnouncementBarProps = {
    items: AnnouncementItem[];
    onAction?: (item: AnnouncementItem) => void;
    closable?: boolean;
};

export default function AnnouncementBar({ items, onAction, closable = true }: AnnouncementBarProps) {
    const [isClosed, setIsClosed] = useState(false);

    return (
        <div className="border-b border-border bg-background/95 backdrop-blur-sm sticky top-0 z-40 transition-colors">
            <div className="container-site max-w-7xl mx-auto flex items-center justify-between h-14 px-4 sm:px-6 lg:px-8">
                <div className="flex items-center gap-4 text-sm text-text-muted">
                    {items.map((item) => (
                        <span key={item.id} className="flex items-center gap-1.5">
                            {item.text}
                        </span>
                    ))}
                </div>

                {closable && (
                    <button
                        type="button"
                        onClick={() => setIsClosed(true)}
                        aria-label="Close announcement"
                        className="text-[10px] font-semibold uppercase tracking-[0.1em] text-brand-accent hover:underline transition-colors"
                    >
                        ✕
                    </button>
                )}
            </div>
        </div>
    );
}

export { AnnouncementBar, type AnnouncementBarProps, type AnnouncementItem };