import React, { useEffect, useState } from 'react';

const initialForm = {
    title: '',
    department_id: '',
    position_id: '',
    description: '',
    requirements: '',
    salary_min: '',
    salary_max: '',
    employment_type: '',
    posted_at: new Date().toISOString().slice(0, 10),
    closing_date: '',
    openings: '1',
    status: 'open',
};

export default function RootJobPostingsCreate() {
    const pageTitle = 'Add Job Posting';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [departments, setDepartments] = useState([]);
    const [positions, setPositions] = useState([]);
    const [form, setForm] = useState(initialForm);
    const [saving, setSaving] = useState(false);

    useEffect(() => { document.title = pageTitle; }, []);
    useEffect(() => {
        const controller = new AbortController();
        async function loadOptions() {
            try {
                const [dRes, pRes] = await Promise.all([
                    fetch('/api/departments?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                    fetch('/api/positions?limit=5000', { method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal }),
                ]);
                if (dRes.ok) setDepartments((await dRes.json())?.data || []);
                if (pRes.ok) setPositions((await pRes.json())?.data || []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadOptions();
        return () => controller.abort();
    }, []);

    const onChange = (e) => setForm((prev) => ({ ...prev, [e.target.name]: e.target.value }));

    const onSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        const body = new FormData();
        body.append('_token', csrfToken);
        Object.entries(form).forEach(([k, v]) => body.append(k, v || ''));

        try {
            const res = await fetch('/job-postings', { method: 'POST', body, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Create failed (${res.status})`);
            window.location.href = '/job-postings';
        } catch (err) {
            console.error(err);
            window.alert('Unable to save job posting.');
        } finally { setSaving(false); }
    };

    return <div className="page-content"><h1>{pageTitle}</h1><div className="form-card card"><div className="card-body"><form action="/job-postings" method="POST" onSubmit={onSubmit}><input type="hidden" name="_token" value={csrfToken} /><div className="mb-3"><label htmlFor="title" className="form-label">Title <span className="text-danger">*</span></label><input type="text" name="title" id="title" className="form-control" value={form.title} onChange={onChange} required /></div><div className="row g-3"><div className="col-md-6"><label htmlFor="department_id" className="form-label">Department</label><select name="department_id" id="department_id" className="form-select" value={form.department_id} onChange={onChange}><option value="">- Select -</option>{departments.map((d) => <option key={d.id} value={d.id}>{d.name}</option>)}</select></div><div className="col-md-6"><label htmlFor="position_id" className="form-label">Position</label><select name="position_id" id="position_id" className="form-select" value={form.position_id} onChange={onChange}><option value="">- Select -</option>{positions.map((p) => <option key={p.id} value={p.id}>{p.name}</option>)}</select></div></div><div className="mb-3 mt-3"><label htmlFor="description" className="form-label">Description</label><textarea name="description" id="description" className="form-control" rows="5" value={form.description} onChange={onChange}></textarea></div><div className="mb-3"><label htmlFor="requirements" className="form-label">Requirements</label><textarea name="requirements" id="requirements" className="form-control" rows="4" value={form.requirements} onChange={onChange}></textarea></div><div className="row g-3"><div className="col-md-4"><label htmlFor="salary_min" className="form-label">Salary Min</label><input type="number" step="0.01" name="salary_min" id="salary_min" className="form-control" value={form.salary_min} onChange={onChange} /></div><div className="col-md-4"><label htmlFor="salary_max" className="form-label">Salary Max</label><input type="number" step="0.01" name="salary_max" id="salary_max" className="form-control" value={form.salary_max} onChange={onChange} /></div><div className="col-md-4"><label htmlFor="employment_type" className="form-label">Employment Type</label><input type="text" name="employment_type" id="employment_type" className="form-control" value={form.employment_type} onChange={onChange} placeholder="e.g. Full-time" /></div></div><div className="row g-3 mt-1"><div className="col-md-4"><label htmlFor="posted_at" className="form-label">Posted At</label><input type="date" name="posted_at" id="posted_at" className="form-control" value={form.posted_at} onChange={onChange} /></div><div className="col-md-4"><label htmlFor="closing_date" className="form-label">Closing Date</label><input type="date" name="closing_date" id="closing_date" className="form-control" value={form.closing_date} onChange={onChange} /></div><div className="col-md-4"><label htmlFor="openings" className="form-label">Openings</label><input type="number" name="openings" id="openings" className="form-control" value={form.openings} onChange={onChange} /></div></div><div className="mb-3 mt-3"><label htmlFor="status" className="form-label">Status</label><select name="status" id="status" className="form-select" value={form.status} onChange={onChange}><option value="open">Open</option><option value="closed">Closed</option><option value="filled">Filled</option></select></div><div><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Saving...' : 'Save Job Posting'}</button><a href="/job-postings" className="btn btn-outline-secondary ms-2">Cancel</a></div></form></div></div></div>;
}
