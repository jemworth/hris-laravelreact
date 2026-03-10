import React, { useMemo } from 'react';

function clamp(value, min, max) {
    return Math.min(max, Math.max(min, value));
}

export default function PaginationPartial({
    page,
    perPage,
    total,
    className = '',
    onPageChange,
    previousLabel = 'Prev',
    nextLabel = 'Next',
    showWhenSinglePage = false,
}) {
    const safePerPage = Math.max(1, Number(perPage) || 10);
    const totalRows = Math.max(0, Number(total) || 0);
    const totalPages = Math.max(1, Math.ceil(totalRows / safePerPage));
    const safePage = clamp(Number(page) || 1, 1, totalPages);

    const summary = useMemo(() => {
        if (totalRows === 0) return 'No results';
        const firstItem = (safePage - 1) * safePerPage + 1;
        const lastItem = Math.min(totalRows, safePage * safePerPage);
        return `Showing ${firstItem} to ${lastItem} of ${totalRows} results`;
    }, [safePage, safePerPage, totalRows]);

    if (!showWhenSinglePage && totalPages <= 1) {
        return (
            <div className={`page-pagination d-flex align-items-center ${className}`.trim()}>
                <div className="text-muted small">{summary}</div>
            </div>
        );
    }

    return (
        <div className={`page-pagination d-flex flex-wrap align-items-center justify-content-between gap-2 ${className}`.trim()}>
            <div className="text-muted small">{summary}</div>
            <div className="d-flex gap-2 align-items-center">
                <button
                    type="button"
                    className="btn btn-sm btn-outline-secondary"
                    disabled={safePage <= 1}
                    onClick={() => onPageChange?.(safePage - 1)}
                >
                    {previousLabel}
                </button>
                <span className="small text-muted">Page {safePage} of {totalPages}</span>
                <button
                    type="button"
                    className="btn btn-sm btn-outline-secondary"
                    disabled={safePage >= totalPages}
                    onClick={() => onPageChange?.(safePage + 1)}
                >
                    {nextLabel}
                </button>
            </div>
        </div>
    );
}
