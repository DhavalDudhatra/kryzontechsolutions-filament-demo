import { Head, Link } from '@inertiajs/react';
import { Home, LifeBuoy, RefreshCw } from 'lucide-react';
import { home } from '@/routes';

export default function Page500() {
    return (
        <>
            <Head title="Something went wrong | KryzonMart" />
            <main className="flex min-h-[70vh] items-center justify-center bg-background px-4 py-12 sm:py-16">
                <div className="w-full max-w-lg text-center">
                    <p className="font-heading text-7xl font-bold tracking-[-0.06em] text-primary sm:text-8xl">500</p>
                    <h1 className="mt-4 font-heading text-2xl font-semibold tracking-[-0.02em] text-foreground">
                        We hit a snag
                    </h1>
                    <p className="mt-2 text-sm leading-6 text-muted-foreground">
                        Something went wrong on our side. Try again, or return to the storefront while we sort it out.
                    </p>
                    <div className="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <button
                            type="button"
                            onClick={() => window.location.reload()}
                            className="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                        >
                            <RefreshCw className="size-4" aria-hidden="true" />
                            Try again
                        </button>
                        <Link
                            href={home.url()}
                            className="inline-flex h-10 items-center justify-center gap-2 rounded-md border border-border bg-card px-5 text-sm font-medium text-foreground transition-colors hover:bg-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                        >
                            <Home className="size-4" aria-hidden="true" />
                            Go home
                        </Link>
                    </div>
                    <Link href="/support" className="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-primary underline-offset-4 hover:underline">
                        <LifeBuoy className="size-4" aria-hidden="true" />
                        Contact support
                    </Link>
                </div>
            </main>
        </>
    );
}
