import { Head, Link, useForm } from '@inertiajs/react';
import { ShoppingBag } from 'lucide-react';

export default function Login({ status }: { status?: string }) {
    const form = useForm({ email: '', password: '', remember: false });

    return (
        <>
            <Head title="Sign in" />
            <main className="flex min-h-screen items-center justify-center bg-slate-100 px-4 py-12 dark:bg-zinc-950">
                <div className="w-full max-w-md">
                    <Link href="/" className="flex items-center justify-center gap-2">
                        <span className="flex size-11 items-center justify-center rounded-2xl bg-blue-700 text-white">
                            <ShoppingBag className="size-6" aria-hidden="true" />
                        </span>
                        <span className="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Kryzon<span className="text-blue-700 dark:text-blue-400">Store</span></span>
                    </Link>

                    <div className="mt-6 rounded-2xl border bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-8">
                        <h1 className="text-2xl font-semibold text-slate-900 dark:text-white">Sign in</h1>
                        <p className="mt-1 text-sm text-slate-600 dark:text-zinc-400">Welcome back! Sign in to continue shopping.</p>

                        {status && <p className="mt-4 rounded-lg bg-green-50 px-3 py-2 text-sm font-medium text-green-800 dark:bg-green-950/50 dark:text-green-300">{status}</p>}

                        <form
                            onSubmit={(event) => {
                                event.preventDefault();
                                form.post('/login', { onFinish: () => form.setData('password', '') });
                            }}
                            className="mt-6 space-y-4"
                        >
                            <label className="block text-sm font-medium text-slate-800 dark:text-zinc-200">
                                Email
                                <input
                                    type="email"
                                    name="email"
                                    autoComplete="email"
                                    required
                                    value={form.data.email}
                                    onChange={(event) => form.setData('email', event.target.value)}
                                    className="mt-1.5 w-full rounded-lg border px-3 py-2.5 focus:border-blue-600 focus:outline-none dark:border-zinc-700 dark:bg-zinc-950"
                                />
                                {form.errors.email && <span className="mt-1.5 block text-sm text-red-600 dark:text-red-400">{form.errors.email}</span>}
                            </label>

                            <label className="block text-sm font-medium text-slate-800 dark:text-zinc-200">
                                Password
                                <input
                                    type="password"
                                    name="password"
                                    autoComplete="current-password"
                                    required
                                    value={form.data.password}
                                    onChange={(event) => form.setData('password', event.target.value)}
                                    className="mt-1.5 w-full rounded-lg border px-3 py-2.5 focus:border-blue-600 focus:outline-none dark:border-zinc-700 dark:bg-zinc-950"
                                />
                                {form.errors.password && <span className="mt-1.5 block text-sm text-red-600 dark:text-red-400">{form.errors.password}</span>}
                            </label>

                            <label className="flex items-center gap-2 text-sm text-slate-700 dark:text-zinc-300">
                                <input
                                    type="checkbox"
                                    checked={form.data.remember}
                                    onChange={(event) => form.setData('remember', event.target.checked)}
                                    className="size-4 rounded border-gray-300 accent-blue-700"
                                />
                                Keep me signed in
                            </label>

                            <button
                                type="submit"
                                disabled={form.processing}
                                className="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-amber-400 px-5 py-3 text-sm font-bold uppercase tracking-wide text-slate-900 transition hover:bg-amber-300 disabled:opacity-60"
                            >
                                {form.processing ? 'Signing in…' : 'Sign in'}
                            </button>
                        </form>

                        <p className="mt-6 border-t pt-5 text-center text-sm text-slate-600 dark:border-zinc-800 dark:text-zinc-400">
                            New to KryzonStore?{' '}
                            <Link href="/register" className="font-semibold text-blue-700 hover:underline dark:text-blue-400">
                                Create your account
                            </Link>
                        </p>
                    </div>
                </div>
            </main>
        </>
    );
}
