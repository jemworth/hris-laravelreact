import React, { useEffect, useMemo, useState } from 'react';

function getAssetIdFromPath() {
    const match = window.location.pathname.match(/\/assets\/([^/]+)\/?$/);
    return match ? match[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '-';
    return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function statusBadge(status) {
    if (status === 'assigned') return 'primary';
    if (status === 'maintenance') return 'warning';
    return 'secondary';
}

export default function RootAssetsShow() {
    const pageTitle = 'Asset Details';
    const assetId = getAssetIdFromPath();
    const [asset, setAsset] = useState(null);
    const [categories, setCategories] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadData() {
            if (!assetId) return;
            setLoading(true);
            try {
                const [assetRes, categoriesRes, employeesRes] = await Promise.all([
                    fetch(`/api/assets/${assetId}`, {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                    fetch('/api/asset-categories?limit=500', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                    fetch('/api/employees?limit=500', {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    }),
                ]);

                if (!assetRes.ok) throw new Error(`Asset load failed (${assetRes.status})`);
                if (!categoriesRes.ok) throw new Error(`Categories load failed (${categoriesRes.status})`);
                if (!employeesRes.ok) throw new Error(`Employees load failed (${employeesRes.status})`);

                const assetPayload = await assetRes.json();
                const categoriesPayload = await categoriesRes.json();
                const employeesPayload = await employeesRes.json();

                setAsset(assetPayload || null);
                setCategories(Array.isArray(categoriesPayload?.data) ? categoriesPayload.data : []);
                setEmployees(Array.isArray(employeesPayload?.data) ? employeesPayload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            } finally {
                setLoading(false);
            }
        }

        loadData();
        return () => controller.abort();
    }, [assetId]);

    const categoryName = useMemo(() => {
        if (!asset?.category_id) return '-';
        const category = categories.find((item) => String(item.id) === String(asset.category_id));
        return category?.name || `Category #${asset.category_id}`;
    }, [asset, categories]);

    const assignedEmployee = useMemo(() => {
        if (!asset?.assigned_employee_id) return null;
        return employees.find((item) => String(item.id) === String(asset.assigned_employee_id)) || null;
    }, [asset, employees]);

    const assignedEmployeeName = assignedEmployee
        ? assignedEmployee.full_name || [assignedEmployee.first_name, assignedEmployee.middle_name, assignedEmployee.last_name].filter(Boolean).join(' ') || `Employee #${assignedEmployee.id}`
        : '';

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="d-flex justify-content-between align-items-center mb-3">
                <nav aria-label="breadcrumb">
                    <ol className="breadcrumb mb-0">
                        <li className="breadcrumb-item"><a href="/assets">Assets</a></li>
                        <li className="breadcrumb-item active">{asset?.name || `Asset #${assetId}`}</li>
                    </ol>
                </nav>
                <div>
                    <a href={assetId ? `/assets/${assetId}/edit` : '/assets'} className="btn btn-outline-primary btn-sm"><i className="bi bi-pencil me-1"></i>Edit</a>
                    <a href="/assets" className="btn btn-outline-secondary btn-sm">Back</a>
                </div>
            </div>

            <div className="page-card">
                <div className="card-header">Asset Information</div>
                <div className="card-body">
                    {loading ? <p className="text-muted mb-3">Loading asset details...</p> : null}
                    <div className="detail-row">
                        <span className="detail-label">Name</span>
                        <span className="detail-value">{asset?.name || '-'}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Category</span>
                        <span className="detail-value">{categoryName}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Serial Number</span>
                        <span className="detail-value">{asset?.serial_number || '-'}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Assigned To</span>
                        <span className="detail-value">
                            {assignedEmployee ? <a href={`/employees/${assignedEmployee.id}`}>{assignedEmployeeName}</a> : '-'}
                        </span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Purchase Date</span>
                        <span className="detail-value">{formatDate(asset?.purchase_date)}</span>
                    </div>
                    <div className="detail-row">
                        <span className="detail-label">Status</span>
                        <span className="detail-value"><span className={`badge bg-${statusBadge(asset?.status)}`}>{asset?.status ? `${asset.status.charAt(0).toUpperCase()}${asset.status.slice(1)}` : 'Available'}</span></span>
                    </div>
                </div>
            </div>
        </div>
    );
}
