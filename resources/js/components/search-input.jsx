import React from 'react';

export default function SearchInputPartial({
    id = 'search',
    name = 'search',
    value,
    onChange,
    placeholder = 'Search...',
    className = '',
    inputClassName = '',
    showSubmitButton = true,
    submitAriaLabel = 'Submit search',
}) {
    return (
        <>
            <input
                id={id}
                type="text"
                name={name}
                value={value}
                onChange={(e) => onChange?.(e.target.value)}
                className={`form-control search-form-input ${inputClassName} ${className}`.trim()}
                placeholder={placeholder}
            />
            {showSubmitButton ? (
                <button type="submit" className="btn btn-outline-secondary" aria-label={submitAriaLabel}>
                    <i className="bi bi-search"></i>
                </button>
            ) : null}
        </>
    );
}
