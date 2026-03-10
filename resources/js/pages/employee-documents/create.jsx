import React, { useEffect, useMemo, useState } from 'react';

const DOCUMENT_TYPES = ['Contract', 'ID', 'Certification', 'Training', 'Other'];

function getEmployeeIdFromSearch() {
    const params = new URLSearchParams(window.location.search);
    const raw = params.get('employee_id') || '';
    if (raw && /^\d+$/.test(raw)) return raw;

    const match = window.location.pathname.match(/^\/employees\/(\d+)\/documents(?:\/create)?\/?$/);
    return match ? match[1] : '';
}

export default function RootEmployeeDocumentsCreate() {
    const pageTitle = 'Add Document';
    const employeeId = getEmployeeIdFromSearch();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [employee, setEmployee] = useState(null);
    const [saving, setSaving] = useState(false);
    const [form, setForm] = useState({ type: '', name: '', file: null, issue_date: '', expiry_date: '', description: '' });

    useEffect(() => { document.title = pageTitle; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadEmployee() {
            if (!employeeId) return;
            try {
                const res = await fetch(`/api/employees/${employeeId}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) return;
                const payload = await res.json();
                setEmployee(payload || null);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            }
        }
        loadEmployee();
        return () => controller.abort();
    }, [employeeId]);

    const employeeName = useMemo(() => {
        if (!employee) return employeeId ? `Employee #${employeeId}` : 'Employee';
        return employee.full_name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ') || `Employee #${employee.id}`;
    }, [employee, employeeId]);

    const onChange = (e) => {
        const { name, value, files } = e.target;
        if (name === 'file') {
            setForm((prev) => ({ ...prev, file: files && files[0] ? files[0] : null }));
            return;
        }
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!employeeId) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('type', form.type || '');
        payload.append('name', form.name || '');
        if (form.file) payload.append('file', form.file);
        payload.append('issue_date', form.issue_date || '');
        payload.append('expiry_date', form.expiry_date || '');
        payload.append('description', form.description || '');

        try {
            const res = await fetch(`/employees/${employeeId}/documents`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Upload failed (${res.status})`);
            window.location.href = `/employee-documents?employee_id=${employeeId}`;
        } catch (err) {
            console.error(err);
            window.alert('Unable to upload document.');
        } finally { setSaving(false); }
    };

    if (!employeeId) return <div className="page-content"><h1>{pageTitle}</h1><div className="alert alert-info">Open this page with `?employee_id=` to add a document.</div></div>;

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="mb-3"><nav aria-label="breadcrumb"><ol className="breadcrumb mb-0"><li className="breadcrumb-item"><a href="/employees">Employees</a></li><li className="breadcrumb-item"><a href={`/employees/${employeeId}`}>{employeeName}</a></li><li className="breadcrumb-item"><a href={`/employee-documents?employee_id=${employeeId}`}>Documents</a></li><li className="breadcrumb-item active">Add Document</li></ol></nav></div>
            <div className="page-card"><div className="card-header">Upload Document</div><div className="card-body">
                <form action={`/employees/${employeeId}/documents`} method="POST" onSubmit={onSubmit} encType="multipart/form-data">
                    <input type="hidden" name="_token" value={csrfToken} />
                    <div className="mb-3"><label htmlFor="type" className="form-label">Document Type <span className="text-danger">*</span></label><select name="type" id="type" className="form-select" value={form.type} onChange={onChange} required><option value="">Select type</option>{DOCUMENT_TYPES.map((t) => <option key={t} value={t}>{t}</option>)}</select></div>
                    <div className="mb-3"><label htmlFor="name" className="form-label">Document Name <span className="text-danger">*</span></label><input type="text" name="name" id="name" className="form-control" value={form.name} onChange={onChange} required maxLength={150} /></div>
                    <div className="mb-3"><label htmlFor="file" className="form-label">File <span className="text-danger">*</span></label><input type="file" name="file" id="file" className="form-control" onChange={onChange} required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" /><small className="text-muted">Max 10MB. PDF, DOC, DOCX, JPG, PNG</small></div>
                    <div className="row"><div className="col-md-6 mb-3"><label htmlFor="issue_date" className="form-label">Issue Date</label><input type="date" name="issue_date" id="issue_date" className="form-control" value={form.issue_date} onChange={onChange} /></div><div className="col-md-6 mb-3"><label htmlFor="expiry_date" className="form-label">Expiry Date</label><input type="date" name="expiry_date" id="expiry_date" className="form-control" value={form.expiry_date} onChange={onChange} /></div></div>
                    <div className="mb-3"><label htmlFor="description" className="form-label">Description</label><textarea name="description" id="description" className="form-control" rows={2} value={form.description} onChange={onChange}></textarea></div>
                    <div className="d-flex gap-2"><button type="submit" className="btn btn-primary" disabled={saving}>{saving ? 'Uploading...' : 'Upload'}</button><a href={`/employee-documents?employee_id=${employeeId}`} className="btn btn-outline-secondary">Cancel</a></div>
                </form>
            </div></div>
        </div>
    );
}
