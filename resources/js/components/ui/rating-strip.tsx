import { Star } from 'lucide-react';

type RatingStripProps = {
    rating: number;  // 0-5
    totalReviews: number;
    showCount?: boolean;
};

export default function RatingStrip({ rating, totalReviews, showCount = true }: RatingStripProps) {
    const filledStars = Math.floor(rating);
    const halfStar = rating % 1 >= 0.5 ? 1 : 0;
    const emptyStars = 5 - filledStars - (halfStar ? 1 : 0);

    return (
        <div className="flex items-center gap-1">
            {Array.from({ length: filledStars }).map((_, i) => (
                <Star
                    key={i}
                    className="size-4 fill-warning text-warning"
                    aria-hidden="true"
                />
            ))}
            {halfStar && (
                <Star
                    key={filledStars}
                    className="size-4 fill-warning/50 text-warning"
                    aria-hidden="true"
                />
            )}
            {Array.from({ length: emptyStars }).map((_, i) => (
                <Star
                    key={filledStars + halfStar + i}
                    className="size-4 fill-current text-current/30"
                    aria-hidden="true"
                />
            ))}

            {showCount && (
                <span className="ml-2 text-xs text-text-muted">
                    ({totalReviews})
                </span>
            )}
        </div>
    );
}

export { RatingStrip, type RatingStripProps };