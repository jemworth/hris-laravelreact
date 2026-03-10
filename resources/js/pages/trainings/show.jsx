import React, { useEffect, useMemo, useState } from 'react';

function getIdFromPath() {
    const m = window.location.pathname.match(/\/trainings\/([^/]+)\/?$/);
    return m ? m[1] : '';
}

function formatDate(value) {
    if (!value) return '-';
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return '-';
    return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
}

function statusBadge(status) {
    const s = String(status || '').toLowerCase();
    if (s === 'completed') return 'success';
    if (s === 'cancelled') return 'secondary';
    return 'primary';
}

export default function RootTrainingsShow() {
    const id = getIdFromPath();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [training, setTraining] = useState(null);
    const [employees, setEmployees] = useState([]);
    const [selectedEmployeeIds, setSelectedEmployeeIds] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => { document.title = 'Training Details'; }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadAll() {
            if (!id) { setLoading(false); return; }
            try {
                const [trainingRes, employeesRes] = await Promise.all([
                    fetch(`/api/trainings/${id}`, { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                    fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } }),
                ]);
                if (trainingRes.ok) setTraining(await trainingRes.json());
                if (employeesRes.ok) {
                    const payload = await employeesRes.json();
                    setEmployees(Array.isArray(payload?.data) ? payload.data : []);
                }
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally { setLoading(false); }
        }
        loadAll();
        return () => controller.abort();
    }, [id]);

    const assignedRows = Array.isArray(training?.employee_trainings)
        ? training.employee_trainings
        : (Array.isArray(training?.employeeTrainings) ? training.employeeTrainings : []);

    const employeeMap = useMemo(() => {
        const map = new Map();
        employees.forEach((emp) => {
            const name = emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ');
            map.set(String(emp.id), `${name || `Employee #${emp.id}`} (${emp.employee_id || emp.id})`);
        });
        return map;
    }, [employees]);

    const assignedSet = useMemo(() => new Set(assignedRows.map((x) => String(x.employee_id))), [assignedRows]);

    const onAssign = async (e) => {
        e.preventDefault();
        if (!id || selectedEmployeeIds.length === 0) return;
        const payload = new FormData();
        payload.append('_token', csrfToken);
        selectedEmployeeIds.forEach((empId) => payload.append('employee_ids[]', String(empId)));

        try {
            const res = await fetch(`/api/trainings/${id}/employee-trainings`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Assign failed (${res.status})`);
            window.location.reload();
        } catch (err) {
            console.error(err);
            window.alert('Unable to assign employees.');
        }
    };

    const onRemove = async (assignmentId) => {
        if (!id || !assignmentId) return;
        if (!window.confirm('Remove this employee from training?')) return;
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('_method', 'DELETE');

        try {
            const res = await fetch(`/api/trainings/${id}/employee-trainings/${assignmentId}`, { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(`Remove failed (${res.status})`);
            window.location.reload();
        } catch (err) {
            console.error(err);
            window.alert('Unable to remove employee from training.');
        }
    };

    return (
        <div className="page-content">
            <div className="d-flex justify-content-between align-items-center mb-3">
                <h1 className="mb-0">Training Details</h1>
                <div><a href={`/trainings/${id}/edit`} className="btn btn-outline-primary btn-sm"><i className="bi bi-pencil me-1"></i>Edit</a><a href="/trainings" className="btn btn-outline-secondary btn-sm ms-2">Back</a></div>
            </div>

            <div className="detail-card card mb-4"><div className="card-header">Training Information</div><div className="card-body">
                {loading ? <p className="text-muted mb-0">Loading training...</p> : (
                    <>
                        <div className="detail-row"><span className="detail-label">Title</span><span className="detail-value">{training?.title || '-'}</span></div>
                        <div className="detail-row"><span className="detail-label">Status</span><span className="detail-value"><span className={`badge bg-${statusBadge(training?.status)}`}>{training?.status ? `${training.status.charAt(0).toUpperCase()}${training.status.slice(1)}` : '-'}</span></span></div>
                        <div className="detail-row"><span className="detail-label">Provider</span><span className="detail-value">{training?.provider || '-'}</span></div>
                        <div className="detail-row"><span className="detail-label">Type</span><span className="detail-value">{training?.type || '-'}</span></div>
                        <div className="detail-row"><span className="detail-label">Start Date</span><span className="detail-value">{formatDate(training?.start_date)}</span></div>
                        <div className="detail-row"><span className="detail-label">End Date</span><span className="detail-value">{formatDate(training?.end_date)}</span></div>
                        {training?.description ? <div className="detail-row"><span className="detail-label">Description</span><span className="detail-value">{training.description}</span></div> : null}
                    </>
                )}
            </div></div>

            <div className="page-card card"><div className="card-header">Assigned Employees</div><div className="card-body">
                <form onSubmit={onAssign} className="mb-3">
                    <label className="form-label">Select employees to assign</label>
                    <select className="form-select" multiple size="8" value={selectedEmployeeIds} onChange={(e) => setSelectedEmployeeIds(Array.from(e.target.selectedOptions).map((o) => o.value))}>
                        {employees.filter((emp) => !assignedSet.has(String(emp.id))).map((emp) => <option key={emp.id} value={emp.id}>{employeeMap.get(String(emp.id))}</option>)}
                    </select>
                    <small className="text-muted">Hold Ctrl/Cmd to select multiple.</small>
                    <div className="mt-2"><button type="submit" className="btn btn-primary btn-sm">Assign</button></div>
                </form>

                <div className="table-responsive"><table className="table">
                    <thead><tr><th>Employee</th><th>Status</th><th>Completion Date</th><th className="text-end">Actions</th></tr></thead>
                    <tbody>
                        {assignedRows.length === 0 ? <tr><td colSpan="4" className="text-center py-4 text-muted">No employees assigned. Use the selector above to add.</td></tr> : null}
                        {assignedRows.map((et) => (
                            <tr key={et.id}>
                                <td>{et?.employee?.full_name || employeeMap.get(String(et.employee_id)) || '-'}</td>
                                <td><span className={`badge bg-${String(et.status || '').toLowerCase() === 'completed' ? 'success' : 'secondary'}`}>{et.status ? `${et.status.charAt(0).toUpperCase()}${et.status.slice(1)}` : '-'}</span></td>
                                <td>{formatDate(et.completion_date)}</td>
                                <td className="text-end"><button type="button" className="btn btn-sm btn-outline-danger btn-action" onClick={() => onRemove(et.id)}><i className="bi bi-trash"></i></button></td>
                            </tr>
                        ))}
                    </tbody>
                </table></div>
            </div></div>
        </div>
    );
}
