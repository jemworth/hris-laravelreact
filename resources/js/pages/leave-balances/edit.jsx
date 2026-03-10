import React, { useEffect, useState } from 'react';

function getIdFromPath() {
    const match = window.location.pathname.match(/\/leave-balances\/([^/]+)\/edit\/?$/);
    return match ? match[1] : '';
}

export default function RootLeaveBalancesEdit() {
    const pageTitle = 'Edit Leave Balance';
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const [loading, setLoading] = useState(false);
    const [saving, setSaving] = useState(false);
    const [employeeName, setEmployeeName] = useState('');
    const [leaveTypeName, setLeaveTypeName] = useState('');
    const [year, setYear] = useState('');
    const [form, setForm] = useState({ entitled: '', used: '', balance: '', carried_over: '' });

    useEffect(() => {
        document.title = pageTitle;
    }, []);

    useEffect(() => {
        const controller = new AbortController();

        async function loadOne() {
            if (!id) return;
            setLoading(true);
            try {
                const res = await fetch(`/api/leave-balances/${id}`, {
                    method: 'GET',
                    credentials: 'same-origin',
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const row = await res.json();

                setForm({
                    entitled: row?.entitled != null ? String(row.entitled) : '',
                    used: row?.used != null ? String(row.used) : '',
                    balance: row?.balance != null ? String(row.balance) : '',
                    carried_over: row?.carried_over != null ? String(row.carried_over) : '0',
                });

                setYear(String(row?.year || ''));

                if (row?.employee_id) {
                    const empRes = await fetch(`/api/employees/${row.employee_id}`, {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    });
                    if (empRes.ok) {
                        const emp = await empRes.json();
                        const fullName = emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ');
                        setEmployeeName(fullName || `Employee #${row.employee_id}`);
                    }
                }

                if (row?.leave_type_id) {
                    const ltRes = await fetch(`/api/leave-types/${row.leave_type_id}`, {
                        method: 'GET',
                        credentials: 'same-origin',
                        signal: controller.signal,
                        headers: { Accept: 'application/json' },
                    });
                    if (ltRes.ok) {
                        const lt = await ltRes.json();
                        setLeaveTypeName(lt?.name || `Leave Type #${row.leave_type_id}`);
                    }
                }
            } catch (err) {
                if (err.name !== 'AbortError') {
                    console.error(err);
                    window.alert('Unable to load leave balance.');
                }
            } finally {
                setLoading(false);
            }
        }

        loadOne();
        return () => controller.abort();
    }, [id]);

    const onChange = (e) => {
        const { name, value } = e.target;
        setForm((prev) => ({ ...prev, [name]: value }));
    };

    const onSubmit = async (e) => {
        e.preventDefault();
        if (!id) return;
        setSaving(true);

        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'PUT');
        payload.append('entitled', form.entitled || '0');
        payload.append('used', form.used || '0');
        payload.append('balance', form.balance || '0');
        payload.append('carried_over', form.carried_over || '0');

        try {
            const res = await fetch(`/leave-balances/${id}`, {
                method: 'POST',
                body: payload,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error(`Update failed (${res.status})`);
            window.location.href = '/leave-balances';
        } catch (err) {
            console.error(err);
            window.alert('Unable to update leave balance.');
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="page-content">
            <h1>{pageTitle}</h1>
            <div className="form-card card">
                <div className="card-body">
                    <p className="text-muted mb-3">{employeeName || '-'} - {leaveTypeName || '-'} {year ? `(${year})` : ''}</p>
                    <form action={id ? `/leave-balances/${id}` : '#'} method="POST" onSubmit={onSubmit}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <input type="hidden" name="_method" value="PUT" />
                        <div className="row">
                            <div className="col-md-6 mb-3">
                                <label htmlFor="entitled" className="form-label">Entitled <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="entitled" id="entitled" className="form-control" value={form.entitled} onChange={onChange} required disabled={loading} />
                            </div>
                            <div className="col-md-6 mb-3">
                                <label htmlFor="used" className="form-label">Used <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="used" id="used" className="form-control" value={form.used} onChange={onChange} required disabled={loading} />
                            </div>
                        </div>
                        <div className="row">
                            <div className="col-md-6 mb-3">
                                <label htmlFor="balance" className="form-label">Balance <span className="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="balance" id="balance" className="form-control" value={form.balance} onChange={onChange} required disabled={loading} />
                            </div>
                            <div className="col-md-6 mb-3">
                                <label htmlFor="carried_over" className="form-label">Carried Over</label>
                                <input type="number" step="0.01" min="0" name="carried_over" id="carried_over" className="form-control" value={form.carried_over} onChange={onChange} disabled={loading} />
                            </div>
                        </div>
                        <div>
                            <button type="submit" className="btn btn-primary" disabled={saving || loading}>{saving ? 'Saving...' : 'Update Balance'}</button>
                            <a href="/leave-balances" className="btn btn-outline-secondary ms-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    );
}
