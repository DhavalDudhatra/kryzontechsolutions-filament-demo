import { Head } from '@inertiajs/react';
import CategoryTile from '@/components/category-tile';
import SectionHeading from '@/components/section-heading';

type Category = {
    id: number;
    name: string;
    image: string | null;
    products_count: number;
};

interface Props {
    categories?: Category[];
    default_no_image?: string;
}

export default function CategoriesPage({ categories, default_no_image }: Props) {
    const safeCategories = Array.isArray(categories) ? categories : [];
    const fallback = default_no_image || '/no-image.jpeg';

    return (
        <>
            <Head title="Shop by category" />
            <main className="py-8 bg-background text-foreground">
                <div className="container-site">
                    <SectionHeading title="Shop by category" viewAllHref="/products" />
                    <div className="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-5">
                        {safeCategories.map((category) => (
                            <CategoryTile
                                key={category.id}
                                category={category}
                                fallback={fallback}
                            />
                        ))}
                    </div>
                    {safeCategories.length === 0 && (
                        <div className="py-10 text-center text-sm text-muted-foreground">
                            No categories found
                        </div>
                    )}
                </div>
            </main>
        </>
    );
}