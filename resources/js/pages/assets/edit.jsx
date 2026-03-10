import React, { useEffect, useState } from 'react';

function getAssetIdFromPath() {
    const match = window.location.pathname.match(/\/assets\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

function toIsoDate(value) {
    if (!value) return '';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return '';
    return date.toISOString().slice(0, 10);
}

export default function RootAssetsEdit() {
    const pageTitle = 'Edit Asset';
    const assetId = getAssetIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [categories, setCategories] = useState([]);
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({
        name: '',
        category_id: '',
        serial_number: '',
        assigned_employee_id: '',
        purchase_date: '',
        status: 'available',
    });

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

                setCategories(Array.isArray(categoriesPayload?.data) ? categoriesPayload.data : []);
                setEmployees(Array.isArray(employeesPayload?.data) ? employeesPayload.data : []);
                setForm({
                    name: assetPayload?.name || '',
                    category_id: assetPayload?.category_id ? String(assetPayload.category_id) : '',
                    serial_number: assetPayload?.serial_number || '',
                    assigned_employee_id: assetPayload?.assigned_employee_id ? String(assetPayload.assigned_employee_id) : '',
                    purchase_date: toIsoDate(assetPayload?.purchase_date),
                    status: assetPayload?.status || 'available',
                });
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load asset details.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadData();
        return () => controller.abort();
    }, [assetId]);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        if (!assetId) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('name', form.name || '');
        payload.append('category_id', form.category_id || '');
        payload.append('serial_number', form.serial_number || '');
        payload.append('assigned_employee_id', form.assigned_employee_id || '');
        payload.append('purchase_date', form.purchase_date || '');
        payload.append('status', form.status || 'available');

        try {
            const res = await fetch(`/assets/${assetId}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/assets';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update asset.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="form-card card">
                <div className="card-body">
                    <form action={assetId ? `/assets/${assetId}` : '#'} method="POST" onSubmit={handleSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />
                        <div className="mb-3">
                            <label htmlFor="name" className="form-label">Name <span className="text-danger">*</span></label>
                            <input type="text" name="name" id="name" className="form-control" value={form.name} onChange={handleChange} required disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="category_id" className="form-label">Category</label>
                            <select name="category_id" id="category_id" className="form-select" value={form.category_id} onChange={handleChange} disabled={loading}>
                                <option value="">- Select -</option>
                                {categories.map((category) => (
                                    <option key={category.id} value={category.id}>{category.name || `Category #${category.id}`}</option>
                                ))}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="serial_number" className="form-label">Serial Number</label>
                            <input type="text" name="serial_number" id="serial_number" className="form-control" value={form.serial_number} onChange={handleChange} disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="assigned_employee_id" className="form-label">Assigned Employee</label>
                            <select name="assigned_employee_id" id="assigned_employee_id" className="form-select" value={form.assigned_employee_id} onChange={handleChange} disabled={loading}>
                                <option value="">- None -</option>
                                {employees.map((employee) => {
                                    const name = employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ');
                                    return <option key={employee.id} value={employee.id}>{name || `Employee #${employee.id}`}</option>;
                                })}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="purchase_date" className="form-label">Purchase Date</label>
                            <input type="date" name="purchase_date" id="purchase_date" className="form-control" value={form.purchase_date} onChange={handleChange} disabled={loading} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="status" className="form-label">Status</label>
                            <select name="status" id="status" className="form-select" value={form.status} onChange={handleChange} disabled={loading}>
                                <option value="available">Available</option>
                                <option value="assigned">Assigned</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="retired">Retired</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Update Asset'}</button>
                            <a href="/assets" className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
