import { Head, Link, useForm } from '@inertiajs/react';
import { ShoppingBag, ShieldCheck } from 'lucide-react';

export default function ForgotPassword({ status }: { status?: string }) {
    const form = useForm({ email: '' });

    return (
        <>
            <Head title="Forgot password" />
            <main className="flex min-h-screen items-center justify-center bg-muted px-4 py-12">
                <div className="w-full max-w-md">
                    <Link href="/" className="flex items-center justify-center gap-2">
                        <span className="flex size-10 items-center justify-center rounded-md bg-primary text-primary-foreground">
                            <ShoppingBag className="size-5" aria-hidden="true" />
                        </span>
                        <span className="text-xl font-semibold tracking-tight text-foreground">KryzonMart</span>
                    </Link>

                    <div className="mt-6 rounded-md border border-border bg-card p-6 shadow-card sm:p-8">
                        <h1 className="text-2xl font-semibold text-foreground">Forgot password</h1>
                        <p className="mt-1 text-sm text-muted-foreground">Enter your email and we will send a reset link.</p>

                        {status && <p className="mt-4 rounded-md bg-success/10 px-3 py-2 text-sm font-medium text-success">{status}</p>}

                        <form
                            onSubmit={(event) => {
                                event.preventDefault();
                                form.post('/forgot-password');
                            }}
                            className="mt-6 space-y-4"
                        >
                            <label className="block text-sm font-medium text-foreground">
                                Email
                                <input
                                    type="email"
                                    name="email"
                                    autoComplete="email"
                                    required
                                    value={form.data.email}
                                    onChange={(event) => form.setData('email', event.target.value)}
                                    className="mt-1.5 h-10 w-full rounded-md border border-input bg-card px-3 text-sm text-foreground outline-none transition-colors focus:border-ring focus:ring-2 focus:ring-ring/20"
                                />
                                {form.errors.email && <span className="mt-1.5 block text-sm text-error">{form.errors.email}</span>}
                            </label>

                            <button
                                type="submit"
                                disabled={form.processing}
                                className="inline-flex h-10 w-full items-center justify-center rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 disabled:opacity-60"
                            >
                                {form.processing ? 'Sending...' : 'Send reset link'}
                            </button>
                        </form>

                        <p className="mt-6 border-t border-border pt-5 text-center text-sm text-muted-foreground">
                            Remembered your password?{' '}
                            <Link href="/login" className="font-medium text-primary hover:underline">
                                Sign in
                            </Link>
                        </p>

                        <p className="mt-4 flex items-center justify-center gap-1.5 text-xs text-muted-foreground">
                            <ShieldCheck className="size-3.5" aria-hidden="true" />
                            Your information is protected with secure, encrypted sessions.
                        </p>
                    </div>
                </div>
            </main>
        </>
    );
}