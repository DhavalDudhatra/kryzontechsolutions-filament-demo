import React from 'react';

type SkeletonLineProps = {
    className?: string;
    width?: string | number;
    height?: string | number;
    borderRadius?: string;
};

type SkeletonAvatarProps = {
    className?: string;
    size?: number;
};

type SkeletonButtonProps = {
    className?: string;
    width?: string | number;
};

/* ==========================================================================
   SKELOADER COMPONENTS
   ========================================================================== */

/* Skeleton Line - Used for paragraph text rows */
export function SkeletonLine({ className, width = '100%', height = '12px', borderRadius = '4px' }: SkeletonLineProps) {
    return (
        <div 
            className={`animate-pulse rounded-${borderRadius} bg-slate-100 dark:bg-zinc-800 ${
                className || ''
            }`}
            style={{ width, height }}
        />
    );
}

/* Skeleton Paragraph - Multiple lines for text content */
export function SkeletonParagraph({ className, numberOfLines = 3 }: { className?: string; numberOfLines?: number }) {
    const lines = [];
    for (let i = 0; i < numberOfLines; i++) {
        lines.push(
            <SkeletonLine 
                key={i} 
                width={i === 0 ? '80%' : '60%'} 
                height={i === 0 ? '12px' : '10px'} 
            />
        );
    }
    return <div className={`mt-{i === 0 ? '4' : '2'} space-y-1.5 ${className || ''}`}>{lines}</div>;
}

/* Skeleton Avatar - For user avatars in tables */
export function SkeletonAvatar({ className, size = 32 }: SkeletonAvatarProps) {
    return (
        <div 
            className={`rounded-full animate-pulse bg-slate-100 dark:bg-zinc-800 size-${size} ${
                className || ''
            }`}
        />
    );
}

/* Skeleton Button - For action buttons */
export function SkeletonButton({ className, width = '120px' }: SkeletonButtonProps) {
    return (
        <div 
            className={`rounded-md h-8 w-${width} animate-pulse bg-slate-100 dark:bg-zinc-800 ${className || ''}`}
        />
    );
}

/* Skeleton Table Row - For table rows */
export function SkeletonTableRow({ className }: { className?: string }) {
    return (
        <div 
            className={`border-y -mx-3 my-3 rounded-md p-3 animate-pulse bg-slate-100 dark:bg-zinc-800 ${className || ''}`}
        />
    );
}

/* Skeleton Image - For product images */
export function SkeletonImage({ className, width = '100%', height = '80px' }: { className?: string; width?: string | number; height?: string | number }) {
    return (
        <div 
            className={`rounded-md animate-pulse bg-slate-100 dark:bg-zinc-800 w-full h-${height} ${className || ''}`}
            style={{ width, height }}
        />
    );
}

/* ==========================================================================
   USAGE EXAMPLES
   ========================================================================== */

/* In a table with no data: */
<EmptyState type="products" />
< SkeletonParagraph numberOfLines={3} />

/* In a loading state: */
<SkeletonParagraph numberOfLines={3} />
<SkeletonAvatar size={32} />
<SkeletonButton width={120} />

/* In a table skeleton loader: */
<SkeletonTableRow className="h-20" />