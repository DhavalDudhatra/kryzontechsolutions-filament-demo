import { Head } from '@inertiajs/react';

const faqs = [['How do I place an order?', 'Open a product, select Continue to checkout, enter your delivery details, and submit the order.'], ['Can I change or cancel an order?', 'Contact support as soon as possible. The admin team can update an order while its status still allows changes.'], ['How are delivery charges calculated?', 'Delivery charges are shown during checkout before you submit the order.'], ['How can I track my order?', 'Use the order number from your confirmation email when contacting support.']];

export default function Faqs() {
    return <><Head title="FAQs" /><main className="min-h-screen bg-slate-50 px-5 py-16 dark:bg-zinc-950 sm:px-8"><div className="mx-auto max-w-3xl"><p className="text-sm font-semibold uppercase tracking-[0.18em] text-blue-700 dark:text-blue-300">Customer help</p><h1 className="mt-3 text-4xl font-semibold tracking-tight text-slate-950 dark:text-white">Frequently asked questions</h1><div className="mt-10 space-y-4">{faqs.map(([question, answer]) => <details key={question} className="rounded-2xl border bg-white p-5 dark:border-zinc-800 dark:bg-zinc-900"><summary className="cursor-pointer font-semibold">{question}</summary><p className="mt-3 leading-7 text-slate-600 dark:text-zinc-300">{answer}</p></details>)}</div></div></main></>;
}
