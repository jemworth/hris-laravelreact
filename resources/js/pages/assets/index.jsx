import React, { useEffect, useMemo, useState } from 'react';
import SearchInputPartial from '../../components/search-input';
import SortableThPartial from '../../components/sortable-th';

function getFilterParams() {
    const params = new URLSearchParams(window.location.search);
    return {
        search: params.get('search') || '',
        sortBy: params.get('sort_by') || 'name',
        sortOrder: params.get('sort_order') || 'asc',
    };
}

function getAssetStatusBadge(status) {
    if (status === 'assigned') return 'primary';
    if (status === 'maintenance') return 'warning';
    return 'secondary';
}

function normalizeSortValue(value) {
    const allow = ['name', 'serial_number', 'status', 'purchase_date'];
    return allow.includes(value) ? value : 'name';
}

export default function RootAssetsIndex() {
    const pageTitle = 'Assets';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [assets, setAssets] = useState([]);
    const [categories, setCategories] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [filters, setFilters] = useState(getFilterParams);

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadData() {
            setLoading(true);
            setError('');
            try {
                const [assetsRes, categoriesRes, employeesRes] = await Promise.all([
                    fetch('/api/assets?limit=500', {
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

                if (!assetsRes.ok) throw new Error(`Assets load failed (${assetsRes.status})`);
                if (!categoriesRes.ok) throw new Error(`Asset categories load failed (${categoriesRes.status})`);
                if (!employeesRes.ok) throw new Error(`Employees load failed (${employeesRes.status})`);

                const assetsPayload = await assetsRes.json();
                const categoriesPayload = await categoriesRes.json();
                const employeesPayload = await employeesRes.json();

                setAssets(Array.isArray(assetsPayload?.data) ? assetsPayload.data : []);
                setCategories(Array.isArray(categoriesPayload?.data) ? categoriesPayload.data : []);
                setEmployees(Array.isArray(employeesPayload?.data) ? employeesPayload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    setError('Unable to load assets.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadData();
        return () => controller.abort();
    }, []);

    const categoryMap = useMemo(() => {
        const map = new Map();
        categories.forEach((category) => {
            map.set(String(category.id), category.name || `Category #${category.id}`);
        });
        return map;
    }, [categories]);

    const employeeMap = useMemo(() => {
        const map = new Map();
        employees.forEach((employee) => {
            const name = employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ');
            map.set(String(employee.id), name || `Employee #${employee.id}`);
        });
        return map;
    }, [employees]);

    const visibleAssets = useMemo(() => {
        const query = filters.search.trim().toLowerCase();
        const sortBy = normalizeSortValue(filters.sortBy);
        const sortOrder = filters.sortOrder === 'desc' ? 'desc' : 'asc';

        const filtered = assets.filter((asset) => {
            if (!query) return true;
            const categoryName = categoryMap.get(String(asset.category_id)) || '';
            const assignedName = employeeMap.get(String(asset.assigned_employee_id)) || '';
            const haystack = [asset.name, asset.serial_number, categoryName, assignedName, asset.status].filter(Boolean).join(' ').toLowerCase();
            return haystack.includes(query);
        });

        filtered.sort((a, b) => {
            const aValue = (a?.[sortBy] || '').toString().toLowerCase();
            const bValue = (b?.[sortBy] || '').toString().toLowerCase();
            if (aValue < bValue) return sortOrder === 'asc' ? -1 : 1;
            if (aValue > bValue) return sortOrder === 'asc' ? 1 : -1;
            return 0;
        });

        return filtered;
    }, [assets, categoryMap, employeeMap, filters]);

    const handleFilterChange = (e) => {
        const { name, value } = e.target;
        setFilters((prev) => ({ ...prev, [name]: value }));
    };

    const applyFiltersToUrl = (e) => {
        e.preventDefault();
        applyUrl(filters);
    };

    const applyUrl = (next) => {
        const merged = { ...filters, ...next };
        const params = new URLSearchParams();
        if (merged.search) params.set('search', merged.search);
        if (merged.sortBy) params.set('sort_by', normalizeSortValue(merged.sortBy));
        if (merged.sortOrder) params.set('sort_order', merged.sortOrder === 'desc' ? 'desc' : 'asc');
        const query = params.toString();
        const nextUrl = query ? `/assets?${query}` : '/assets';
        window.history.replaceState({}, '', nextUrl);
        setFilters(merged);
    };

    const onSortChange = (column, order) => {
        applyUrl({ sortBy: column, sortOrder: order });
    };

    const handleDelete = async (asset) => {
        if (!asset?.id) return;
        if (!window.confirm('Delete this asset?')) return;

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/assets/${asset.id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`Delete failed (${res.status})`);
            setAssets((prev) => prev.filter((item) => item.id !== asset.id));
        } catch (err) {
            console.error(err);
            window.alert('Unable to delete asset.');
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="page-toolbar">
                <form action="/assets" method="GET" onSubmit={applyFiltersToUrl} className="toolbar-filters d-flex gap-2 align-items-center flex-wrap">
                    <SearchInputPartial value={filters.search} onChange={(search) => setFilters((prev) => ({ ...prev, search }))} placeholder="Search assets..." />
                    <select name="sortBy" className="form-select" value={filters.sortBy} onChange={handleFilterChange}>
                        <option value="name">Sort by Name</option>
                        <option value="serial_number">Sort by Serial Number</option>
                        <option value="status">Sort by Status</option>
                        <option value="purchase_date">Sort by Purchase Date</option>
                    </select>
                    <select name="sortOrder" className="form-select" value={filters.sortOrder} onChange={handleFilterChange}>
                        <option value="asc">Ascending</option>
                        <option value="desc">Descending</option>
                    </select>
                </form>
                <a href="/assets/create" className="btn btn-primary"><i className="bi bi-plus-lg me-1"></i>Add Asset</a>
            </div>

            <div className="page-card">
                <div className="table-responsive">
                    <table className="table">
                        <thead>
                            <tr>
                                <SortableThPartial column="name" label="Name" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th>Category</th>
                                <SortableThPartial column="serial_number" label="Serial Number" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th>Assigned To</th>
                                <SortableThPartial column="status" label="Status" currentSort={filters.sortBy} currentOrder={filters.sortOrder} onSortChange={onSortChange} />
                                <th className="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {loading ? (
                                <tr>
                                    <td colSpan="6" className="text-center py-4 text-muted">Loading assets...</td>
                                </tr>
                            ) : error ? (
                                <tr>
                                    <td colSpan="6" className="text-center py-4 text-danger">{error}</td>
                                </tr>
                            ) : visibleAssets.length === 0 ? (
                                <tr>
                                    <td colSpan="6" className="text-center py-4 text-muted">No assets found.</td>
                                </tr>
                            ) : (
                                visibleAssets.map((asset) => (
                                    <tr key={asset.id}>
                                        <td>{asset.name || '-'}</td>
                                        <td>{categoryMap.get(String(asset.category_id)) || '-'}</td>
                                        <td>{asset.serial_number || '-'}</td>
                                        <td>{employeeMap.get(String(asset.assigned_employee_id)) || '-'}</td>
                                        <td><span className={`badge bg-${getAssetStatusBadge(asset.status)}`}>{asset.status ? `${asset.status.charAt(0).toUpperCase()}${asset.status.slice(1)}` : 'Available'}</span></td>
                                        <td className="text-end">
                                            <a href={`/assets/${asset.id}`} className="btn btn-sm btn-outline-info btn-action"><i className="bi bi-eye"></i></a>
                                            <a href={`/assets/${asset.id}/edit`} className="btn btn-sm btn-outline-secondary btn-action"><i className="bi bi-pencil"></i></a>
                                            <form action={`/assets/${asset.id}`} method="POST" className="d-inline" onSubmit={(e) => e.preventDefault()}>
                                                <input type="hidden" name="_token" value={csrfToken} />
                                                <input type="hidden" name="_method" value="DELETE" />
                                                <button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => handleDelete(asset)}><i className="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
