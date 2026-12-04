import React, { useRef, useState, useEffect } from 'react';
import { useStore } from '@/store';
import { useNavigate } from '@inertiajs/react';
import {
    Loader2,
    CheckCircle,
    XCircle,
    Loader,
    ArrowUpDown,
    Calendar,
    TrendingUp,
    Users,
    Folder,
    UsersRound,
    Settings,
    Shield,
    FileText,
    Mail,
    Layout,
    MenuHorizontal,
} from 'lucide-react';
import { useToast } from '@/hooks/use-toast';
import { useStore as useAuthStore } from '@/store/auth';

interface AdminTableProps {
    columns: { key: string; header: string; sortable?: boolean; className?: string }[];
    data: any[];
    title: string;
    loading?: boolean;
    actions?: (row: any) => React.ReactNode[];
    onRowAction?: (row: any, action: string) => void;
    bulkActions?: { label: string; onClick: (rows: any[]) => void; disabled?: (row: any) => boolean }[];
    emptyState?: {
        title: string;
        description: string;
        ctaText?: string;
        ctaAction?: () => void;
    };
    stickyHeader?: boolean;
    responsiveBreakpoint?: string;
    onBulkConfirm?: (rows: any[]) => boolean;
}

export default function AdminTable({ 
    columns, 
    data, 
    title, 
    loading = false, 
    actions, 
    onRowAction, 
    bulkActions, 
    emptyState,
    stickyHeader = true,
    responsiveBreakpoint = 'sm',
    onBulkConfirm 
}: AdminTableProps) {
    const { showToast } = useToast();
    const authStore = useAuthStore();
    const navigate = useNavigate();
    const tableRef = useRef<HTMLDivElement>(null);

    // Column visibility state
    const [visibleColumns, setVisibleColumns] = useState(
        columns.map(col => col.key)
    );

    // Mobile row detail state
    const [openDetails, setOpenDetails] = useState<Record<string, boolean>>({});

    // Check if reduced motion is preferred
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Handle bulk action confirmation
    const confirmBulkAction = async (rows: any[], action: string) => {
        if (onBulkConfirm) {
            const confirmed = onBulkConfirm(rows);
            if (confirmed === false) return false;
            if (confirmed === true) return true;
        }
        
        // Default confirmation dialog
        const count = rows.length;
        const actionText = action.replace('bulk-', '').replace('-', ' ');
        
        if (!window.confirm(`Are you sure you want to ${actionText} ${count} ${count === 1 ? 'item' : 'items'}?`)) {
            return false;
        }
        return true;
    };

    // Handle individual row action
    const handleRowAction = (row: any, action: string) => {
        if (onRowAction) {
            onRowAction(row, action);
            return;
        }
        
        showToast({
            title: 'Action Performed',
            description: `${action.replace('bulk-', '').replace('-', ' ')} completed successfully`,
            variant: 'success',
        });
    };

    // Render empty state
    const renderEmptyState = () => {
        if (!emptyState) return null;
        
        return (
            <div className='col-span-full py-8 text-center'>
                <Loader2 className='mx-auto mb-3 size-8 text-slate-400' />
                <h3 className='text-xl font-medium text-text-muted-foreground'>{emptyState.title}</h3>
                <p className='mt-2 text-text-muted-foreground'>{emptyState.description}</p>
                {emptyState.ctaText && (
                    <button
                        onClick={emptyState.ctaAction}
                        className='mt-4 inline-flex rounded-md bg-accent px-3 py-2 text-sm font-medium text-accent-foreground hover:bg-accent/90 focus:outline-none focus:ring-2 focus:ring-accent/20'
                    >
                        {emptyState.ctaText}
                    </button>
                )}
            </div>
        );
    };

    if (loading || data.length === 0) {
        return renderEmptyState();
    }

    // Sort handler
    const sortColumn = (key: string) => {
        // Simple sort toggling - in production would use proper state
        showToast({
            title: 'Sort',
            description: `Sorting by ${columns.find(c => c.key === key)?.header}`,
            variant: 'info',
        });
    };

    return (
        <div className='w-full rounded-lg border-border overflow-hidden' ref={tableRef}>
            <div className='overflow-x-auto'>
                <table className='w-full collapse border-border'>
                    <thead>
                        <tr>
                            {columns.map((column, colIndex) => (
                                <th 
                                    key={column.key}
                                    className={`
                                        p-3 text-left text-xs font-medium text-text-muted-foreground 
                                        ${column.className || ''}
                                        ${stickyHeader ? 'sort-none' : ''}
                                    `}
                                >
                                    {column.header}
                                    {column.sortable && (
                                        <svg 
                                            className='size-3 ml-1 text-slate-400 transition-transform'
                                            viewBox='0 0 24 24'
                                            fill='currentColor'
                                        >
                                            <path d='M5 12hM19 12' />
                                            <path 
                                                className='sort-icon' 
                                                d='M6 9l6 6 6-6' 
                                            />
                                        </svg>
                                    )}
                                </th>
                            ))}
                        </tr>
                    </thead>
                    <tbody>
                        {data.map((row, rowIndex) => (
                            <tr 
                                key={row.id || rowIndex}
                                className={`
                                    border-b transition-colors 
                                    ${stickyHeader ? 'data-[sticky=true] sticky top-0 z-10 bg-white/95 backdrop-blur-sm border-b border-border' : ''}
                                    hover:bg-slate-50 dark:hover:bg-zinc-900
                                `}
                            >
                                {columns.map((column, colIndex) => {
                                    const value = row[column.key];
                                    const isBoolean = typeof value === 'boolean';
                                    const isDate = value instanceof Date || (typeof value === 'string' && value.includes('/'));
                                    
                                    return (
                                        <td 
                                            key={colIndex}
                                            className={`
                                                p-3 text-sm text-text-foreground 
                                                align-middle 
                                                ${column.className || ''}
                                            `}
                                        >
                                            {isBoolean ? (
                                                <span 
                                                    className={`flex items-center gap-2 ${value ? 'text-accent' : 'text-slate-400'}`}
                                                >
                                                    {value ? <CheckCircle className='size-4' /> : <XCircle className='size-4' />}
                                                </span>
                                            ) : isDate ? (
                                                <span className='text-xs text-slate-500'>{new Date(value).toLocaleDateString()}</span>
                                            ) : typeof value === 'number' ? (
                                                <span className='font-medium'>{value}</span>
                                            ) : (
                                                <span className='truncate max-w-xs' title={String(value)}>{String(value).length > 50 ? String(value).substring(0, 50) + '...' : String(value)}</span>
                                            )}
                                        </td>
                                    );
                                })}
                                
                                {/* Actions Column */}
                                {actions && columns.some(c => c.key === 'actions') && (
                                    <td className='p-3 whitespace-nowrap'>
                                        <div className='flex items-center gap-1.5 text-sm'>
                                            {actions.map((action, actionIndex) => (
                                                <button
                                                    key={actionIndex}
                                                    onClick={() => handleRowAction(row, action)}
                                                    className='flex size-5 items-center justify-center rounded-lg hover:bg-slate-100 dark:hover:bg-zinc-800 transition-colors'
                                                >
                                                    {/* Action icon would go here */}
                                                </button>
                                            ))}
                                        </div>
                                    </td>
                                )}
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {/* Column Visibility Toggle (desktop only) */}
            {stickyHeader && window.innerWidth >= responsiveBreakpoint && (
                <div className='px-3 py-2 text-xs text-text-muted-foreground flex flex-wrap gap-2'>
                    <button 
                        onClick={() => setVisibleColumns(
                            columns.map(col => col.key)
                        )}
                        className='flex-1 rounded-md bg-slate-100 dark:bg-zinc-800 text-text-foreground px-2 py-1 hover:bg-slate-200 dark:hover:bg-zinc-700 transition-colors'
                    >
                        Select Columns
                    </button>
                </div>
            )}

            {/* Mobile: Row Details Toggle */}
            {responsiveBreakpoint === 'sm' && data.length > 0 && (
                <div className='px-3 py-2 text-xs text-text-muted-foreground'>
                    {data[rowIndex] && openDetails[rowIndex] ? (
                        <p className='text-slate-500'>Row details would show here on mobile</p>
                    ) : null}
                </div>
            )}
        </div>
    );
}