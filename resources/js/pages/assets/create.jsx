import React, { useEffect, useState } from 'react';

export default function RootAssetsCreate() {
    const pageTitle = 'Add Asset';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [categories, setCategories] = useState([]);
    const [employees, setEmployees] = useState([]);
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

        async function loadLookupData() {
            try {
                const [categoriesRes, employeesRes] = await Promise.all([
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

                if (!categoriesRes.ok) throw new Error(`Categories load failed (${categoriesRes.status})`);
                if (!employeesRes.ok) throw new Error(`Employees load failed (${employeesRes.status})`);

                const categoriesPayload = await categoriesRes.json();
                const employeesPayload = await employeesRes.json();

                setCategories(Array.isArray(categoriesPayload?.data) ? categoriesPayload.data : []);
                setEmployees(Array.isArray(employeesPayload?.data) ? employeesPayload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                }
            }
        }

        loadLookupData();
        return () => controller.abort();
    }, []);

    const handleChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('name', form.name || '');
        payload.append('category_id', form.category_id || '');
        payload.append('serial_number', form.serial_number || '');
        payload.append('assigned_employee_id', form.assigned_employee_id || '');
        payload.append('purchase_date', form.purchase_date || '');
        payload.append('status', form.status || 'available');

        try {
            const res = await fetch('/assets', {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/assets';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save asset.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>

            <div className="form-card card">
                <div className="card-body">
                    <form action="/assets" method="POST" onSubmit={handleSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="mb-3">
                            <label htmlFor="name" className="form-label">Name <span className="text-danger">*</span></label>
                            <input type="text" name="name" id="name" className="form-control" value={form.name} onChange={handleChange} required />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="category_id" className="form-label">Category</label>
                            <select name="category_id" id="category_id" className="form-select" value={form.category_id} onChange={handleChange}>
                                <option value="">- Select -</option>
                                {categories.map((category) => (
                                    <option key={category.id} value={category.id}>{category.name || `Category #${category.id}`}</option>
                                ))}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="serial_number" className="form-label">Serial Number</label>
                            <input type="text" name="serial_number" id="serial_number" className="form-control" value={form.serial_number} onChange={handleChange} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="assigned_employee_id" className="form-label">Assigned Employee</label>
                            <select name="assigned_employee_id" id="assigned_employee_id" className="form-select" value={form.assigned_employee_id} onChange={handleChange}>
                                <option value="">- None -</option>
                                {employees.map((employee) => {
                                    const name = employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ');
                                    return <option key={employee.id} value={employee.id}>{name || `Employee #${employee.id}`}</option>;
                                })}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label htmlFor="purchase_date" className="form-label">Purchase Date</label>
                            <input type="date" name="purchase_date" id="purchase_date" className="form-control" value={form.purchase_date} onChange={handleChange} />
                        </div>
                        <div className="mb-3">
                            <label htmlFor="status" className="form-label">Status</label>
                            <select name="status" id="status" className="form-select" value={form.status} onChange={handleChange}>
                                <option value="available">Available</option>
                                <option value="assigned">Assigned</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="retired">Retired</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Asset'}</button>
                            <a href="/assets" className="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
