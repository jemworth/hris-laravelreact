import React from 'react';

export default function SortableThPartial({
    column = 'name',
    label,
    sortable = true,
    currentSort,
    currentOrder = 'asc',
    onSortChange,
    className = '',
    buttonClassName = '',
}) {
    const resolvedLabel = label || String(column).replaceAll('_', ' ').replace(/\b\w/g, (c) => c.toUpperCase());
    const isCurrent = currentSort === column;
    const nextOrder = isCurrent && currentOrder === 'asc' ? 'desc' : 'asc';

    if (!sortable) {
        return <th className={className}>{resolvedLabel}</th>;
    }

    return (
        <th className={className}>
            <button
                type="button"
                className={`btn btn-link text-decoration-none text-dark d-inline-flex align-items-center gap-1 p-0 border-0 ${buttonClassName}`.trim()}
                aria-label={`Sort by ${resolvedLabel}`}
                onClick={() => onSortChange?.(column, nextOrder)}
            >
                {resolvedLabel}
                {isCurrent ? (
                    <i className={`bi bi-chevron-${currentOrder === 'asc' ? 'up' : 'down'} small`}></i>
                ) : (
                    <i className="bi bi-chevron-expand text-muted small"></i>
                )}
            </button>
        </th>
    );
}
