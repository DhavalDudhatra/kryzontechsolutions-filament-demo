const currencyFormatter = new Intl.NumberFormat('en-IN', {
    style: 'currency',
    currency: 'INR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
});

const dateFormatter = new Intl.DateTimeFormat('en-IN', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
});

export function formatCurrency(value: number | string): string {
    const number = Number(value);

    // Avoid forcing .00 for whole numbers while keeping paise when present.
    const decimals = Number.isInteger(number) ? 0 : 2;

    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(number);
}

export function formatDate(value: string | null | undefined): string {
    if (! value) {
        return '—';
    }

    return dateFormatter.format(new Date(value));
}

export function formatNumber(value: number): string {
    return new Intl.NumberFormat('en-IN').format(value);
}

export function getIndianNumberFormat(value: number): string {
    // Returns formatted number like 1,19,900
    return formatNumber(value);
}