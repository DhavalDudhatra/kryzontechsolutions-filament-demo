import { Link } from '@inertiajs/react';
import { index as productsIndex } from '@/routes/products';

export type CategoryTileCategory = {
    id: number;
    name: string;
    image: string | null;
    products_count: number;
};

type CategoryTileProps = {
    category: CategoryTileCategory;
    fallback?: string;
};

export default function CategoryTile({ category, fallback = '/no-image.jpeg' }: CategoryTileProps) {
    return (
        <Link href={productsIndex.url({ query: { category: category.id } })} className="group block">
            <div className="k-cut aspect-square w-full overflow-hidden rounded-sm border border-border bg-muted">
                <img
                    src={category.image || fallback}
                    alt={category.name}
                    loading="lazy"
                    decoding="async"
                    className="size-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.02]"
                />
            </div>
            <div className="mt-3">
                <p className="line-clamp-1 font-heading text-sm font-semibold tracking-[-0.01em] text-foreground">
                    {category.name}
                </p>
                <p className="mt-0.5 text-xs text-muted-foreground">
                    {category.products_count} {category.products_count === 1 ? 'item' : 'items'}
                </p>
            </div>
        </Link>
    );
}

export { CategoryTile };
