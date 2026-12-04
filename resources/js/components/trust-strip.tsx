import { RotateCcw, ShieldCheck, Truck } from 'lucide-react';

export default function TrustStrip() {
    const items = [
        { icon: Truck, title: 'Free delivery', copy: 'On eligible orders across India' },
        { icon: RotateCcw, title: '7-day returns', copy: 'Simple, hassle-free returns' },
        { icon: ShieldCheck, title: 'Secure checkout', copy: 'UPI, cards, and COD' },
    ];

    return (
        <div className="border-y border-border bg-card">
            <div className="container-site grid gap-4 py-4 sm:grid-cols-3">
                {items.map(({ icon: Icon, title, copy }) => (
                    <div key={title} className="flex items-start gap-3">
                        <span className="flex size-9 shrink-0 items-center justify-center rounded-sm border border-border bg-background text-primary">
                            <Icon className="size-[18px]" aria-hidden="true" />
                        </span>
                        <div>
                            <p className="text-sm font-semibold text-foreground">{title}</p>
                            <p className="text-xs text-muted-foreground">{copy}</p>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}

export { TrustStrip };
