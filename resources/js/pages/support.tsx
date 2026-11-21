import { Head, Link } from '@inertiajs/react';
import { ArrowRight, LifeBuoy } from 'lucide-react';

export default function Support() {
    return <><Head title="Support" /><main className="min-h-screen bg-slate-50 px-5 py-16 dark:bg-zinc-950 sm:px-8"><div className="mx-auto max-w-4xl rounded-3xl border bg-white p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-12"><LifeBuoy className="size-10 text-blue-600" /><h1 className="mt-6 text-4xl font-semibold tracking-tight">How can we help?</h1><p className="mt-4 max-w-2xl leading-7 text-slate-600 dark:text-zinc-300">Find quick answers in our FAQs or contact the support team for order, product, and delivery assistance.</p><div className="mt-8 flex flex-wrap gap-3"><Link href="/faqs" className="inline-flex items-center gap-2 rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white">Browse FAQs <ArrowRight className="size-4" /></Link><Link href="/contact" className="rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold dark:border-zinc-700">Contact support</Link></div></div></main></>;
}
