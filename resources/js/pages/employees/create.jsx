import React, { useEffect, useState } from 'react';

const initialForm = {
    employee_id: '',
    email: '',
    first_name: '',
    last_name: '',
    middle_name: '',
    department_id: '',
    position_id: '',
    shift_id: '',
    monthly_salary: '',
    employment_status: '',
    address: '',
    create_login: false,
    login_password: '',
    login_password_confirmation: '',
};

export default function RootEmployeesCreate() {
    const pageTitle = 'Add Employee';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [departments, setDepartments] = useState([]);
    const [positions, setPositions] = useState([]);
    const [shifts, setShifts] = useState([]);
    const [photoFile, setPhotoFile] = useState(null);
    const [form, setForm] = useState(initialForm);
    const [saving, setSaving] = useState(false);

    useEffect(() => { document.title = pageTitle; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadOptions() {
            try {
                const [dRes, pRes, sRes] = await Promise.all([
                    fetch('/api/departments?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/positions?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/shifts?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                ]);
                if (dRes.ok) setDepartments((await dRes.json())?.data || []);
                if (pRes.ok) setPositions((await pRes.json())?.data || []);
                if (sRes.ok) setShifts((await sRes.json())?.data || []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadOptions();
        return () => controller.abort();
    }, []);

    const onChange = (e) => {
        const { name, value, type, checked, files } = e.target;
        if (name === 'photo') {
            setPhotoFile(files && files[0] ? files[0] : null);
            return;
        }
        if (type === 'checkbox') {
            setForm((prev) => ({ ...prev, [name]: checked }));
            return;
        }
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        const body = new FormData();
        body.append('_token', csrfToken);
        Object.entries(form).forEach(([k, v]) => {
            if (k === 'create_login') body.append(k, v ? '1' : '');
            else body.append(k, v || '');
        });
        if (photoFile) body.append('photo', photoFile);

        try {
            const res = await fetch('/employees', { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/employees';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save employee.');
        } finally { setSaving(false); }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card"><div className="card-body">
                <form action="/employees" method="POST" onSubmit={onSubmit} encType="multipart/form-data">
                    <input type="hidden" name="_token" value={csrfToken} />
                    <div className="row g-3">
                        <div className="col-12"><label htmlFor="photo" className="form-label">Photo</label><input type="file" name="photo" id="photo" className="form-control form-control-sm" onChange={onChange} accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" /><small className="text-muted">Max 2MB. JPG, PNG, GIF, WebP.</small></div>
                        <div className="col-md-6"><label htmlFor="employee_id" className="form-label">Employee ID <span className="text-danger">*</span></label><input type="text" name="employee_id" id="employee_id" className="form-control" value={form.employee_id} onChange={onChange} required /></div>
                        <div className="col-md-6"><label htmlFor="email" className="form-label">Email <span className="text-danger">*</span></label><input type="email" name="email" id="email" className="form-control" value={form.email} onChange={onChange} required /></div>
                        <div className="col-md-4"><label htmlFor="first_name" className="form-label">First Name <span className="text-danger">*</span></label><input type="text" name="first_name" id="first_name" className="form-control" value={form.first_name} onChange={onChange} required /></div>
                        <div className="col-md-4"><label htmlFor="last_name" className="form-label">Last Name <span className="text-danger">*</span></label><input type="text" name="last_name" id="last_name" className="form-control" value={form.last_name} onChange={onChange} required /></div>
                        <div className="col-md-4"><label htmlFor="middle_name" className="form-label">Middle Name</label><input type="text" name="middle_name" id="middle_name" className="form-control" value={form.middle_name} onChange={onChange} /></div>
                        <div className="col-md-6"><label htmlFor="department_id" className="form-label">Department</label><select name="department_id" id="department_id" className="form-select" value={form.department_id} onChange={onChange}><option value="">- Select -</option>{departments.map((d) => <option key={d.id} value={d.id}>{d.name}</option>)}</select></div>
                        <div className="col-md-6"><label htmlFor="position_id" className="form-label">Position</label><select name="position_id" id="position_id" className="form-select" value={form.position_id} onChange={onChange}><option value="">- Select -</option>{positions.map((p) => <option key={p.id} value={p.id}>{p.name}</option>)}</select></div>
                        <div className="col-md-6"><label htmlFor="shift_id" className="form-label">Shift</label><select name="shift_id" id="shift_id" className="form-select" value={form.shift_id} onChange={onChange}><option value="">- Select -</option>{shifts.map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}</select></div>
                        <div className="col-md-6"><label htmlFor="monthly_salary" className="form-label">Monthly Salary</label><input type="number" step="0.01" name="monthly_salary" id="monthly_salary" className="form-control" value={form.monthly_salary} onChange={onChange} /></div>
                        <div className="col-md-6"><label htmlFor="employment_status" className="form-label">Employment Status</label><select name="employment_status" id="employment_status" className="form-select" value={form.employment_status} onChange={onChange}><option value="">- Select -</option><option value="active">Active</option><option value="inactive">Inactive</option><option value="resigned">Resigned</option></select></div>
                        <div className="col-12"><label htmlFor="address" className="form-label">Address</label><textarea name="address" id="address" className="form-control" rows="2" value={form.address} onChange={onChange}></textarea></div>
                        <div className="col-12"><hr className="my-3" /><h6 className="mb-3">Login Account</h6><div className="form-check mb-2"><input type="checkbox" name="create_login" id="create_login" className="form-check-input" checked={form.create_login} onChange={onChange} /><label className="form-check-label" htmlFor="create_login">Create login account for this employee</label></div></div>
                        {form.create_login ? <><div className="col-md-6"><label htmlFor="login_password" className="form-label">Password</label><input type="password" name="login_password" id="login_password" className="form-control" value={form.login_password} onChange={onChange} minLength={6} /></div><div className="col-md-6"><label htmlFor="login_password_confirmation" className="form-label">Confirm Password</label><input type="password" name="login_password_confirmation" id="login_password_confirmation" className="form-control" value={form.login_password_confirmation} onChange={onChange} /></div><div className="col-12"><small className="text-muted">Username will be the Employee ID.</small></div></> : null}
                    </div>
                    <div className="mt-3"><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Employee'}</button><a href="/employees" className="btn btn-outline-secondary ms-2">Cancel</a></div>
                </form>
            </div></div>
        </div>
    );
}
