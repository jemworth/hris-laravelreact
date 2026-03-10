import React from 'react';

export default function ListToolbarPartial({
    id = 'per_page',
    name = 'per_page',
    label = 'Per page:',
    perPage,
    options = [10, 25, 50, 100],
    onPerPageChange,
    className = '',
    selectClassName = '',
}) {
    return (
        <div className={`d-flex align-items-center gap-2 ${className}`.trim()}>
            <label htmlFor={id} className="form-label mb-0 small text-muted">{label}</label>
            <select
                id={id}
                name={name}
                className={`form-select form-select-sm ${selectClassName}`.trim()}
                style={{ width: 'auto' }}
                value={perPage}
                onChange={(e) => onPerPageChange?.(Number(e.target.value) || 10)}
            >
                {options.map((opt) => <option key={opt} value={opt}>{opt}</option>)}
            </select>
        </div>
    );
}
