import AccountNav from '@/components/account-nav';
import { Head, Link, router, useForm } from '@inertiajs/react';
import { MapPin, Plus, Trash2 } from 'lucide-react';
import { useState } from 'react';

type Address = {
    id: number;
    label: string | null;
    full_name: string;
    phone: string | null;
    address_line1: string;
    address_line2: string | null;
    city: string;
    state: string | null;
    postal_code: string;
    country: string;
    is_default: boolean;
};

interface Props {
    addresses: Address[];
}

export default function AccountAddresses({ addresses }: Props) {
    const safeAddresses = Array.isArray(addresses) ? addresses : [];
    const [showForm, setShowForm] = useState(false);
    const form = useForm({
        label: '',
        full_name: '',
        phone: '',
        address_line1: '',
        address_line2: '',
        city: '',
        state: '',
        postal_code: '',
        country: 'India',
        is_default: false,
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.post('/account/addresses', {
            onSuccess: () => {
                form.reset();
                setShowForm(false);
            },
        });
    };

    const remove = (id: number) => {
        if (!confirm('Delete this address?')) return;
        router.delete(`/account/addresses/${id}`);
    };

    return (
        <>
            <Head title="Addresses" />
            <main className="min-h-screen bg-background px-4 py-8 text-foreground sm:px-6 sm:py-10">
                <div className="mx-auto max-w-6xl space-y-6">
                    <div className="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p className="text-xs font-semibold uppercase tracking-[0.18em] text-muted-foreground">My account</p>
                            <h1 className="mt-1 text-3xl font-semibold tracking-tight text-foreground">Addresses</h1>
                            <p className="mt-1 text-sm text-muted-foreground">Manage your delivery addresses.</p>
                        </div>
                        <button
                            type="button"
                            onClick={() => setShowForm((value) => !value)}
                            className="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
                        >
                            <Plus aria-hidden="true" className="size-4" /> Add address
                        </button>
                    </div>

                    <div className="grid gap-6 md:grid-cols-[13rem_1fr]">
                        <aside className="md:sticky md:top-6">
                            <AccountNav />
                        </aside>

                        <div className="space-y-6">
                            {showForm && (
                                <form onSubmit={submit} className="space-y-4 rounded-md border border-border bg-card p-5 shadow-card">
                                    <div className="grid gap-4 sm:grid-cols-2">
                                        {[
                                            ['label', 'Label (Home/Work)', 'text'],
                                            ['full_name', 'Full name', 'text'],
                                            ['phone', 'Phone', 'text'],
                                            ['address_line1', 'Address line 1', 'text'],
                                            ['address_line2', 'Address line 2', 'text'],
                                            ['city', 'City', 'text'],
                                            ['state', 'State', 'text'],
                                            ['postal_code', 'Postal code', 'text'],
                                            ['country', 'Country', 'text'],
                                        ].map(([name, label, type]) => (
                                            <label key={name} className="block text-sm font-medium text-foreground">
                                                {label}
                                                <input
                                                    type={type}
                                                    value={(form.data as Record<string, any>)[name]}
                                                    onChange={(event) => form.setData(name as any, event.target.value)}
                                                    className="mt-1.5 h-10 w-full rounded-md border border-input bg-card px-3 text-sm text-foreground outline-none transition-colors focus:border-ring focus:ring-2 focus:ring-ring/20"
                                                />
                                                {(form.errors as Record<string, string>)[name] && <span className="mt-1 block text-sm text-error">{(form.errors as Record<string, string>)[name]}</span>}
                                            </label>
                                        ))}
                                    </div>
                                    <label className="flex items-center gap-2 text-sm text-foreground">
                                        <input type="checkbox" checked={form.data.is_default} onChange={(event) => form.setData('is_default', event.target.checked)} className="size-4 accent-primary" />
                                        Set as default
                                    </label>
                                    <div className="flex gap-2">
                                        <button type="submit" disabled={form.processing} className="rounded-md bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 disabled:opacity-60">
                                            {form.processing ? 'Saving...' : 'Save address'}
                                        </button>
                                        <button type="button" onClick={() => setShowForm(false)} className="rounded-md border border-border px-4 py-2.5 text-sm font-medium text-foreground transition-colors hover:bg-muted">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            )}

                            {safeAddresses.length === 0 ? (
                                <div className="flex flex-col items-center rounded-md border border-dashed border-border bg-card px-6 py-16 text-center">
                                    <MapPin aria-hidden="true" className="size-10 text-muted-foreground" />
                                    <h2 className="mt-4 font-semibold text-foreground">No addresses yet</h2>
                                    <p className="mt-1 max-w-sm text-sm text-muted-foreground">Add a delivery address to speed up checkout.</p>
                                </div>
                            ) : (
                                <div className="grid gap-4 sm:grid-cols-2">
                                    {safeAddresses.map((address) => (
                                        <section key={address.id} className="rounded-md border border-border bg-card p-5 shadow-card">
                                            <div className="flex items-start justify-between gap-3">
                                                <div>
                                                    {address.label && <p className="text-xs font-semibold uppercase tracking-wide text-muted-foreground">{address.label}</p>}
                                                    <p className="font-semibold text-foreground">{address.full_name}</p>
                                                    {address.is_default && <span className="mt-1 inline-block rounded-full bg-success/10 px-2 py-0.5 text-xs font-semibold text-success">Default</span>}
                                                </div>
                                                <button type="button" onClick={() => remove(address.id)} className="rounded-md p-2 text-error transition hover:bg-error/10" aria-label="Delete address">
                                                    <Trash2 aria-hidden="true" className="size-4" />
                                                </button>
                                            </div>
                                            <p className="mt-3 text-sm leading-6 text-muted-foreground">
                                                {address.address_line1}
                                                {address.address_line2 ? `, ${address.address_line2}` : ''}
                                                <br />
                                                {address.city}, {address.state ? `${address.state}, ` : ''}{address.postal_code}
                                                <br />
                                                {address.country}
                                            </p>
                                            {address.phone && <p className="mt-2 text-sm text-muted-foreground">{address.phone}</p>}
                                        </section>
                                    ))}
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </main>
        </>
    );
}