import { Head, Link, useForm } from '@inertiajs/react';
import { ShoppingBag, ShieldCheck } from 'lucide-react';

export default function Register() {
    const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });

    return (
        <>
            <Head title="Create account" />
            <main className="flex min-h-screen items-center justify-center bg-muted px-4 py-12">
                <div className="w-full max-w-md">
                    <Link href="/" className="flex items-center justify-center gap-2">
                        <span className="flex size-10 items-center justify-center rounded-md bg-primary text-primary-foreground">
                            <ShoppingBag className="size-5" aria-hidden="true" />
                        </span>
                        <span className="text-xl font-semibold tracking-tight text-foreground">KryzonMart</span>
                    </Link>

                    <div className="mt-6 rounded-md border border-border bg-card p-6 shadow-card sm:p-8">
                        <h1 className="text-2xl font-semibold text-foreground">Create account</h1>
                        <p className="mt-1 text-sm text-muted-foreground">Sign up to track orders, checkout faster and manage your profile.</p>

                        <form
                            onSubmit={(event) => {
                                event.preventDefault();
                                form.post('/register', { onFinish: () => form.setData('password', '') });
                            }}
                            className="mt-6 space-y-4"
                        >
                            <label className="block text-sm font-medium text-foreground">
                                Full name
                                <input
                                    type="text"
                                    name="name"
                                    autoComplete="name"
                                    required
                                    value={form.data.name}
                                    onChange={(event) => form.setData('name', event.target.value)}
                                    className="mt-1.5 h-10 w-full rounded-md border border-input bg-card px-3 text-sm text-foreground outline-none transition-colors focus:border-ring focus:ring-2 focus:ring-ring/20"
                                />
                                {form.errors.name && <span className="mt-1.5 block text-sm text-error">{form.errors.name}</span>}
                            </label>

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

                            <label className="block text-sm font-medium text-foreground">
                                Password
                                <input
                                    type="password"
                                    name="password"
                                    autoComplete="new-password"
                                    required
                                    value={form.data.password}
                                    onChange={(event) => form.setData('password', event.target.value)}
                                    className="mt-1.5 h-10 w-full rounded-md border border-input bg-card px-3 text-sm text-foreground outline-none transition-colors focus:border-ring focus:ring-2 focus:ring-ring/20"
                                />
                                {form.errors.password && <span className="mt-1.5 block text-sm text-error">{form.errors.password}</span>}
                            </label>

                            <label className="block text-sm font-medium text-foreground">
                                Confirm password
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    autoComplete="new-password"
                                    required
                                    value={form.data.password_confirmation}
                                    onChange={(event) => form.setData('password_confirmation', event.target.value)}
                                    className="mt-1.5 h-10 w-full rounded-md border border-input bg-card px-3 text-sm text-foreground outline-none transition-colors focus:border-ring focus:ring-2 focus:ring-ring/20"
                                />
                                {form.errors.password_confirmation && <span className="mt-1.5 block text-sm text-error">{form.errors.password_confirmation}</span>}
                            </label>

                            <button
                                type="submit"
                                disabled={form.processing}
                                className="inline-flex h-10 w-full items-center justify-center rounded-md bg-primary px-5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 disabled:opacity-60"
                            >
                                {form.processing ? 'Creating account…' : 'Create account'}
                            </button>
                        </form>

                        <p className="mt-6 border-t border-border pt-5 text-center text-sm text-muted-foreground">
                            Already have an account?{' '}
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