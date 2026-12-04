import { Table, TableHeader, TableRow, TableCell, TableActions, TableActionMenu, TableActionButton, TableCheckbox, TableToolbar, TableTool, TableTools, TablePagination, TableRowsPerPage, TableEmptyState } from '@filament/react';
import { XMark, Trash, Edit, Eye, RefreshCw, Loader2, CheckCircle, Settings, ColumnView, ColumnSettings, ColumnVisibility } from 'lucide-react';
import { useState, useEffect } from 'react';
import { Inertia } from '@inertiajs/react';

type TableColumn = {
    key: string;
    label: string;
    className?: string;
    align?: 'left' | 'center' | 'right';
    sortable?: boolean;
    cell?: (row: any) => React.ReactNode;
    badge?: boolean;
};

type AdminTableProps = {
    columns: TableColumn[];
    data: any[];
    title?: string;
    actions?: (row: any) => React.ReactNode[];
    onRowAction?: (row: any, action: string) => void;
    loading?: boolean;
    emptyState?: React.ReactNode;
    perPageOptions?: number[];
    perPage?: number;
    url?: string;
    onDelete?: (id: string) => void;
};

export function AdminTable({ columns, data, title, actions, onRowAction, loading, emptyState, perPageOptions = [10, 25, 50, 100], perPage = 10, url }: AdminTableProps) {
    const [rowSelection, setRowSelection] = useState<Set<string>>(new Set());
    const [isColumnVisibilityOpen, setIsColumnVisibilityOpen] = useState(false);
    const [sortBy, setSortBy] = useState<{ key: string; direction: 'asc' | 'desc' } | null>(null);

    // Handle row checkbox selection
    const handleSelectAll = (e: React.ChangeEvent<HTMLInputElement>) => {
        if (e.target.checked) {
            setRowSelection(new Set(data.map((row) => row.id?.toString() ?? row?.id?.toString() ?? '')));
        } else {
            setRowSelection(new Set());
        }
    };

    const handleRowSelect = (id: string, e: React.ChangeEvent<HTMLInputElement>) => {
        setRowSelection(prev => {
            const next = new Set(prev);
            if (e.target.checked) {
                next.add(id);
            } else {
                next.delete(id);
            }
            return next;
        });
    };

    // Column visibility toggle
    const toggleColumnVisibility = (key: string) => {
        setIsColumnVisibilityOpen(!isColumnVisibilityOpen);
        // Would persist to preferences in real implementation
    };

    useEffect(() => {
        // Initialize column preferences
        const storedPrefs = localStorage.getItem('column-visibility');
        if (storedPrefs) {
            // Apply stored preferences
        }
    }, []);

    return (
        <div className="bg-card bg-opacity-100 rounded-lg border border-border">
            {title && (
                <div className="px-4 py-3 border-b border-border font-medium text-lg">
                    {title}
                </div>
            )}

            {loading ? (
                <div className="p-6 text-center">
                    <Loader2 className='mx-auto h-6 w-6 text-primary mb-2' />
                    <span className='text-muted-foreground'>Loading data...</span>
                </div>
            ) : data.length === 0 ? (
                <TableEmptyState
                    heading={emptyState?.heading || 'No items found'}
                    description={emptyState?.description || 'Start by adding your first item.'}
                    callToAction={emptyState?.callToAction && (
                        <button onClick={emptyState.callToAction.onClick} className='mt-2 inline-flex items-center gap-2 bg-accent text-xs font-bold text-accent-foreground rounded hover:bg-accent/90'>
                            <svg className='size-4' aria-hidden='true' />
                            {emptyState.callToAction.label}
                        </button>
                    )}
                    fallback={<Skeleton className='h-64' />}
                >
                    {(emptyState as any).children}
                </TableEmptyState>
            ) : null}

            <Table
                className="w-full rounded-lg overflow-hidden"
                data={data}
                columns={columns.map(col => ({
                    ...col,
                    // Add sortable logic
                    sortable: col.sortable !== false,
                }))}
                rowKey="id"
                selectable={rowSelection.size > 0}
                onSelectAll={handleSelectAll}
                onSelect={handleRowSelect}
                initialState={{
                    page: 1,
                    perPage,
                    sortBy,
                }}
            >
                <TableHeader>
                    {columns.map((col, i) => (
                        <TableCell key={i} className="text-left">
                            {col.label}
                            {col.sortable && (
                                <span className="ml-1 text-xs opacity-50">
                                    {sortBy?.key === col.key ? (sortBy.direction === 'asc' ? '▲' : '▼') : ''}
                                </span>
                            )}
                        </TableCell>
                    ))}
                </TableHeader>

                <TableBody>
                    {data.map((row) => (
                        <TableRow key={row.id?.toString() ?? row?.id?.toString() ?? ''}>
                            <TableCell>
                                <input
                                    type="checkbox"
                                    id={`row-${row.id}`}
                                    checked={rowSelection.has(row.id?.toString() ?? row?.id?.toString() ?? '')}
                                    onChange={(e) => handleRowSelect(row.id?.toString() ?? row?.id?.toString() ?? '', e)}
                                    className='peer cursor-pointer'
                                />
                            </TableCell>

                            {columns.map((col, colIndex) => (
                                <TableCell
                                    key={colIndex}
                                    className={col.className}
                                    style={{ textAlign: col.align }}
                                >
                                    {col.cell ? col.cell(row) : (
                                        <div className="whitespace-nowrap">
                                            {row[col.key]}
                                            {col.badge && <span className="ml-2 badge bg-accent text-xs text-accent-foreground">NEW</span>}
                                        </div>
                                    )}
                                </TableCell>
                            ))}

                            <TableCell>
                                {actions && actions(row).length > 0 ? (
                                    <TableActions>
                                        {actions(row).map((action, i) => (
                                            <TableActionKey
                                                key={i}
                                                accessibilityLabel={action.label}
                                            >
                                                {action.icon ? (
                                                    <svg className='size-3.5' aria-hidden='true'>
                                                        <use href={`#${action.icon}`} />
                                                    </svg>
                                                ) : null}
                                                {action.label && (
                                                    <span className="sr-only">{action.label}</span>
                                                )}
                                            </TableActionKey>
                                        ))}
                                    </TableActions>
                                ) : null}
                            </TableCell>
                        </TableRow>
                    ))}
                </TableBody>
            </Table>

            {/* Table Toolbar - Column visibility, selection, etc. */}
            <TableToolbar className="flex flex-col sm:flex-row gap-3 pt-3 border-t border-border">
                <TableTools>
                    <TableTool type="select-all" />
                    <TableTool type="delete" onClick={() => /* handle bulk delete */}>
                        <Trash className='size-3.5' /> Delete
                    </TableTool>
                    <TableTool type="settings" onClick={() => setIsColumnVisibilityOpen(true)}>
                        <Settings className='size-3.5' /> Columns
                    </TableTool>
                </TableTools>

                <TableRowsPerPage
                    options={perPageOptions}
                    defaultOptions={[10, 25, 50, 100]}
                    value={perPage}
                    onValueChange={setPerPage}
                />
            </TableToolbar>
        </div>
    );
}