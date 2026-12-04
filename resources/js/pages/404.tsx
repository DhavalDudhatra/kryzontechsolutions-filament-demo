import { Head, Link } from '@inertiajs/react';
import { Home, ShoppingBag } from 'lucide-react';
import { home } from '@/routes';
import { index as productsIndex } from '@/routes/products';

export default function Page404() {
    return (
        <>
            <Head title="404 - Page not found | KryzonMart" />
            <main className="flex min-h-[70vh] items-center justify-center bg-background px-4 py-12 sm:py-16">
                <div className="w-full max-w-lg text-center">
                    <p className="font-heading text-7xl font-bold tracking-[-0.06em] text-primary sm:text-8xl">404</p>
                    <h1 className="mt-4 font-heading text-2xl font-semibold tracking-[-0.02em] text-foreground">That page is not here</h1>
                    <p className="mt-2 text-sm text-muted-foreground">
                        The link may be outdated, or the page may have moved. Try one of these starting points.
                    </p>
                    <div className="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <Link
                            href={home.url()}
                            className="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                        >
                            <Home className="size-4" aria-hidden="true" />
                            Go home
                        </Link>
                        <Link
                            href={productsIndex.url()}
                            className="inline-flex h-10 items-center justify-center gap-2 rounded-md border border-border bg-card px-5 text-sm font-medium text-foreground transition-colors hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                        >
                            <ShoppingBag className="size-4" aria-hidden="true" />
                            Browse products
                        </Link>
                    </div>
                </div>
            </main>
        </>
    );
}
