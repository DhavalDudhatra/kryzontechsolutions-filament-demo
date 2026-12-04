import { cn } from '@/lib/utils';

export default function SiteContainer({ className, children, ...props }: React.ComponentProps<'div'>) {
    return (
        <div className={cn('container-site', className)} {...props}>
            {children}
        </div>
    );
}
