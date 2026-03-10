import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/employees\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

export default function RootEmployeesEdit() {
    const pageTitle = 'Edit Employee';
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [departments, setDepartments] = useState([]);
    const [positions, setPositions] = useState([]);
    const [shifts, setShifts] = useState([]);
    const [employee, setEmployee] = useState(null);
    const [photoFile, setPhotoFile] = useState(null);
    const [form, setForm] = useState({ employee_id: '', email: '', first_name: '', last_name: '', middle_name: '', department_id: '', position_id: '', shift_id: '', monthly_salary: '', employment_status: '', address: '' });
    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);

    useEffect(() => { document.title = pageTitle; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadData() {
            if (!id) return;
            setLoading(true);
            try {
                const [empRes, dRes, pRes, sRes] = await Promise.all([
                    fetch(`/api/employees/${id}`, { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/departments?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/positions?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/shifts?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                ]);

                if (empRes.ok) {
                    const emp = await empRes.json();
                    setEmployee(emp || null);
                    setForm({
                        employee_id: emp.employee_id || '',
                        email: emp.email || '',
                        first_name: emp.first_name || '',
                        last_name: emp.last_name || '',
                        middle_name: emp.middle_name || '',
                        department_id: String(emp.department_id || ''),
                        position_id: String(emp.position_id || ''),
                        shift_id: String(emp.shift_id || ''),
                        monthly_salary: emp.monthly_salary ?? '',
                        employment_status: emp.employment_status || '',
                        address: emp.address || '',
                    });
                }
                if (dRes.ok) setDepartments((await dRes.json())?.data || []);
                if (pRes.ok) setPositions((await pRes.json())?.data || []);
                if (sRes.ok) setShifts((await sRes.json())?.data || []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally { setLoading(false); }
        }
        loadData();
        return () => controller.abort();
    }, [id]);

    const onChange = (e) => {
        const { name, value, files } = e.target;
        if (name === 'photo') {
            setPhotoFile(files && files[0] ? files[0] : null);
            return;
        }
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!id) return;
        setSaving(true);
        const body = new FormData();
        body.append('_token', csrfToken);
        body.append('_method', 'PUT');
        Object.entries(form).forEach(([k, v]) => body.append(k, v || ''));
        if (photoFile) body.append('photo', photoFile);

        try {
            const res = await fetch(`/employees/${id}`, { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/employees';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update employee.');
        } finally { setSaving(false); }
    };

    if (!id) return <div className="page-content"><h1>{pageTitle}</h1><div className="alert alert-info">Missing employee id in URL.</div></div>;

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card"><div className="card-body">
                <form action={`/employees/${id}`} method="POST" onSubmit={onSubmit} encType="multipart/form-data">
                    <input type="hidden" name="_token" value={csrfToken} /><input type="hidden" name="_method" value="PUT" />
                    <div className="row g-3">
                        <div className="col-12"><label htmlFor="photo" className="form-label">Photo</label><div className="d-flex align-items-center gap-3">{employee?.photo_path ? <img src={`/storage/${employee.photo_path}`} alt="Photo" className="rounded object-fit-cover" style={{ width: 80, height: 80 }} /> : <span className="rounded bg-secondary d-flex align-items-center justify-content-center text-white" style={{ width: 80, height: 80 }}><i className="bi bi-person fs-2"></i></span>}<div><input type="file" name="photo" id="photo" className="form-control form-control-sm" onChange={onChange} accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" /><small className="text-muted">Max 2MB. JPG, PNG, GIF, WebP.</small></div></div></div>
                        <div className="col-md-6"><label htmlFor="employee_id" className="form-label">Employee ID <span className="text-danger">*</span></label><input type="text" name="employee_id" id="employee_id" className="form-control" value={form.employee_id} onChange={onChange} required disabled={loading} /></div>
                        <div className="col-md-6"><label htmlFor="email" className="form-label">Email <span className="text-danger">*</span></label><input type="email" name="email" id="email" className="form-control" value={form.email} onChange={onChange} required disabled={loading} /></div>
                        <div className="col-md-4"><label htmlFor="first_name" className="form-label">First Name <span className="text-danger">*</span></label><input type="text" name="first_name" id="first_name" className="form-control" value={form.first_name} onChange={onChange} required disabled={loading} /></div>
                        <div className="col-md-4"><label htmlFor="last_name" className="form-label">Last Name <span className="text-danger">*</span></label><input type="text" name="last_name" id="last_name" className="form-control" value={form.last_name} onChange={onChange} required disabled={loading} /></div>
                        <div className="col-md-4"><label htmlFor="middle_name" className="form-label">Middle Name</label><input type="text" name="middle_name" id="middle_name" className="form-control" value={form.middle_name} onChange={onChange} disabled={loading} /></div>
                        <div className="col-md-6"><label htmlFor="department_id" className="form-label">Department</label><select name="department_id" id="department_id" className="form-select" value={form.department_id} onChange={onChange} disabled={loading}><option value="">- Select -</option>{departments.map((d) => <option key={d.id} value={d.id}>{d.name}</option>)}</select></div>
                        <div className="col-md-6"><label htmlFor="position_id" className="form-label">Position</label><select name="position_id" id="position_id" className="form-select" value={form.position_id} onChange={onChange} disabled={loading}><option value="">- Select -</option>{positions.map((p) => <option key={p.id} value={p.id}>{p.name}</option>)}</select></div>
                        <div className="col-md-6"><label htmlFor="shift_id" className="form-label">Shift</label><select name="shift_id" id="shift_id" className="form-select" value={form.shift_id} onChange={onChange} disabled={loading}><option value="">- Select -</option>{shifts.map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}</select></div>
                        <div className="col-md-6"><label htmlFor="monthly_salary" className="form-label">Monthly Salary</label><input type="number" step="0.01" name="monthly_salary" id="monthly_salary" className="form-control" value={form.monthly_salary} onChange={onChange} disabled={loading} /></div>
                        <div className="col-md-6"><label htmlFor="employment_status" className="form-label">Employment Status</label><select name="employment_status" id="employment_status" className="form-select" value={form.employment_status} onChange={onChange} disabled={loading}><option value="">- Select -</option><option value="active">Active</option><option value="inactive">Inactive</option><option value="resigned">Resigned</option></select></div>
                        <div className="col-12"><label htmlFor="address" className="form-label">Address</label><textarea name="address" id="address" className="form-control" rows="2" value={form.address} onChange={onChange} disabled={loading}></textarea></div>
                    </div>
                    <div className="mt-3"><button type="submit" className="btn btn-primary" disabled={loading || saving}>{saving ? 'Updating...' : 'Update Employee'}</button><a href="/employees" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                </form>
            </div></div>
        </div>
    );
}
