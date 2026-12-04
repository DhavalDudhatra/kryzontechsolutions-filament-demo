import { Line, Paragraph, Avatar, Button, TableRow as TableRowComponent, Image } from '@filament/react';

type SkeletonType =
    | 'line'
    | 'paragraph'
    | 'avatar'
    | 'button'
    | 'table-row'
    | 'image';

type SkeletonProps = {
    type: SkeletonType;
    lines?: number;
    width?: string | number;
    size?: 'sm' | 'md' | 'lg';
    animated?: boolean;
};

export function Skeleton({ type, lines = 3, width = '100%', size = 'md', animated = true }: SkeletonProps) {
    const baseClass = 'animate-pulse bg-secondary/20';

    switch (type) {
        case 'line': {
            const lineWidth = typeof width === 'number' ? `${width}px` : width;
            return (
                <Line
                    className={`${baseClass} h-2 ${lines > 1 ? `w-full` : lineWidth}`}
                    animate={animated}
                />
            );
        }

        case 'paragraph': {
            return (
                <Paragraph
                    className={`${baseClass} h-6 w-full rounded-md my-2`}
                    animate={animated}
                />
            );
        }

        case 'avatar': {
            return (
                <Avatar
                    className={`${baseClass} size-8 rounded-md`}
                    animate={animated}
                />
            );
        }

        case 'button': {
            return (
                <Button
                    className={`${baseClass} h-7 w-full rounded-md py-2 my-1 text-sm font-medium`}
                    disabled
                />
            );
        }

        case 'table-row': {
            return (
                <TableRowComponent
                    className={`${baseClass} h-14`}
                    animate={animated}
                />
            );
        }

        case 'image': {
            return (
                <Image
                    className={`${baseClass} h-24 w-full rounded-md my-2`}
                    placeholder="placeholder"
                    animate={animated}
                />
            );
        }

        default:
            return null;
    }
}