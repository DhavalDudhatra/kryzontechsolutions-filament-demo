import * as React from "react";
import { Input } from "./ui/input";
import { Calendar } from "lucide-react";

/** Format a Date as local YYYY-MM-DD (matches native date input semantics). */
function formatDateInput(date: Date | null | undefined): string {
    if (!date) {
        return "";
    }

    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");

    return `${year}-${month}-${day}`;
}

/** Parse a YYYY-MM-DD input value into a local-midnight Date. */
function parseDateInput(value: string): Date | null {
    if (value === "") {
        return null;
    }

    const [year, month, day] = value.split("-").map(Number);

    return new Date(year, (month || 1) - 1, day || 1);
}

export interface DateRangeFilterProps {
    /** Label for the start date input */
    startLabel?: string;
    /** Label for the end date input */
    endLabel?: string;
    /** Placeholder for start date */
    startPlaceholder?: string;
    /** Placeholder for end date */
    endPlaceholder?: string;
    /** Initial start date */
    startDate?: Date | null;
    /** Initial end date */
    endDate?: Date | null;
    /** On start date change */
    onStartChange: (date: Date | null) => void;
    /** On end date change */
    onEndChange: (date: Date | null) => void;
    /** Whether the inputs are disabled */
    disabled?: boolean;
    /** Custom className for the container */
    className?: string;
}

/**
 * Professional Date Range Filter component with calendar icons
 * Used for filtering data by date ranges in admin panels
 */
export function DateRangeFilter({
    startLabel = "Start Date",
    endLabel = "End Date",
    startPlaceholder = "Select start date",
    endPlaceholder = "Select end date",
    startDate,
    endDate,
    onStartChange,
    onEndChange,
    disabled = false,
    className = "",
}: DateRangeFilterProps) {
    return (
        <div className={className} role="group" aria-label="Date range filter">
            <div className="space-y-2">
                {/* Start Date Input */}
                <div className="relative">
                    <label className="absolute left-0 top-1/2 -translate-y-1/2 text-sm text-gray-500 dark:text-gray-400 pointer-events-none">
                        {startLabel}
                    </label>
                    <Input
                        type="date"
                        value={formatDateInput(startDate)}
                        onChange={(e: React.ChangeEvent<HTMLInputElement>) => {
                            onStartChange(parseDateInput(e.target.value));
                        }}
                        placeholder={startPlaceholder}
                        disabled={disabled}
                        className="bg-white pl-28 pr-10 text-slate-900 [color-scheme:light] dark:bg-zinc-950 dark:text-zinc-100 dark:[color-scheme:dark]"
                        autoComplete="off"
                    />
                    {/* Calendar icon */}
                    <span className="absolute right-2 top-1/2 -translate-y-1/2 text-slate-500 dark:text-zinc-400">
                        <Calendar className="h-4 w-4" />
                    </span>
                </div>

                {/* End Date Input */}
                <div className="relative">
                    <label className="absolute left-0 top-1/2 -translate-y-1/2 text-sm text-gray-500 dark:text-gray-400 pointer-events-none">
                        {endLabel}
                    </label>
                    <Input
                        type="date"
                        value={formatDateInput(endDate)}
                        onChange={(e: React.ChangeEvent<HTMLInputElement>) => {
                            onEndChange(parseDateInput(e.target.value));
                        }}
                        placeholder={endPlaceholder}
                        disabled={disabled}
                        className="bg-white pl-28 pr-10 text-slate-900 [color-scheme:light] dark:bg-zinc-950 dark:text-zinc-100 dark:[color-scheme:dark]"
                        autoComplete="off"
                    />
                    {/* Calendar icon */}
                    <span className="absolute right-2 top-1/2 -translate-y-1/2 text-slate-500 dark:text-zinc-400">
                        <Calendar className="h-4 w-4" />
                    </span>
                </div>
            </div>
        </div>
    );
}
