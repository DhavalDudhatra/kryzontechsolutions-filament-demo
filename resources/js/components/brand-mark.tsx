type BrandMarkProps = {
    compact?: boolean;
};

export default function BrandMark({ compact = false }: BrandMarkProps) {
    return (
        <span className="inline-flex items-center" role="img" aria-label="KryzonMart">
            <img
                src="/logo-light.svg"
                alt=""
                className={`${compact ? 'h-7' : 'h-8 sm:h-9'} w-auto dark:hidden`}
            />
            <img
                src="/logo-dark.svg"
                alt=""
                className={`${compact ? 'hidden h-7' : 'hidden h-8 sm:h-9'} w-auto dark:block`}
            />
        </span>
    );
}
