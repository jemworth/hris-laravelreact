import React, { useEffect, useMemo, useState } from 'react';

export default function RootTimeClockIndex() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const [employees, setEmployees] = useState([]);
    const [loading, setLoading] = useState(true);
    const [clockIn, setClockIn] = useState({ employee_id: '', pin: '' });
    const [clockOut, setClockOut] = useState({ employee_id: '', pin: '' });

    useEffect(() => {
        document.title = 'Time Clock - HRIS';
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        async function loadEmployees() {
            try {
                const res = await fetch('/api/employees?limit=5000', { method: 'GET', credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error(`Load failed (${res.status})`);
                const payload = await res.json();
                setEmployees(Array.isArray(payload?.data) ? payload.data : []);
            } catch (err) {
                if (err.name !== 'AbortError') console.error(err);
            } finally {
                setLoading(false);
            }
        }
        loadEmployees();
        return () => controller.abort();
    }, []);

    const employeeOptions = useMemo(() => {
        return employees.map((emp) => {
            const name = emp.full_name || [emp.first_name, emp.middle_name, emp.last_name].filter(Boolean).join(' ');
            return { id: emp.id, label: `${name || `Employee #${emp.id}`} (${emp.employee_id || emp.id})` };
        });
    }, [employees]);

    const submitClockIn = async (e) => {
        e.preventDefault();
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('employee_id', clockIn.employee_id || '');
        payload.append('pin', clockIn.pin || '');

        try {
            const res = await fetch('/api/time-clock/clock-in', { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || data?.success === false) throw new Error(data?.message || `Clock in failed (${res.status})`);
            window.alert(data?.message || 'Clocked in successfully.');
            setClockIn((p) => ({ ...p, pin: '' }));
        } catch (err) {
            console.error(err);
            window.alert(err.message || 'Clock in failed.');
        }
    };

    const submitClockOut = async (e) => {
        e.preventDefault();
        const payload = new FormData();
        payload.append('_token', csrfToken);
        payload.append('employee_id', clockOut.employee_id || '');
        payload.append('pin', clockOut.pin || '');

        try {
            const res = await fetch('/api/time-clock/clock-out', { method: 'POST', body: payload, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json().catch(() => ({}));
            if (!res.ok || data?.success === false) throw new Error(data?.message || `Clock out failed (${res.status})`);
            window.alert(data?.message || 'Clocked out successfully.');
            setClockOut((p) => ({ ...p, pin: '' }));
        } catch (err) {
            console.error(err);
            window.alert(err.message || 'Clock out failed.');
        }
    };

    return (
        <div className="page-content d-flex align-items-center justify-content-center" style={{ minHeight: 'calc(100vh - 120px)' }}>
            <div className="card shadow-sm" style={{ maxWidth: '420px', width: '100%' }}>
                <div className="card-body p-4">
                    <div className="text-center mb-4">
                        <i className="bi bi-clock-history display-4 text-primary"></i>
                        <h4 className="mt-2">Time Clock</h4>
                        <p className="text-muted small mb-0">Select employee first, then enter PIN to clock in or out</p>
                    </div>

                    <form onSubmit={submitClockIn} className="mb-2">
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="mb-3">
                            <label className="form-label">Employee</label>
                            <select className="form-select form-select-lg" required value={clockIn.employee_id} onChange={(e) => setClockIn((p) => ({ ...p, employee_id: e.target.value }))} disabled={loading}>
                                <option value="">-- Select Employee --</option>
                                {employeeOptions.map((emp) => <option key={emp.id} value={emp.id}>{emp.label}</option>)}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label className="form-label">PIN</label>
                            <input type="text" className="form-control form-control-lg text-center" placeholder="Enter PIN" required value={clockIn.pin} onChange={(e) => setClockIn((p) => ({ ...p, pin: e.target.value }))} />
                        </div>
                        <button type="submit" className="btn btn-success w-100 btn-lg"><i className="bi bi-box-arrow-in-down-right me-2"></i>Clock In</button>
                    </form>

                    <form onSubmit={submitClockOut}>
                        <input type="hidden" name="_token" value={csrfToken} />
                        <div className="mb-3">
                            <label className="form-label">Employee</label>
                            <select className="form-select form-select-lg" required value={clockOut.employee_id} onChange={(e) => setClockOut((p) => ({ ...p, employee_id: e.target.value }))} disabled={loading}>
                                <option value="">-- Select Employee --</option>
                                {employeeOptions.map((emp) => <option key={emp.id} value={emp.id}>{emp.label}</option>)}
                            </select>
                        </div>
                        <div className="mb-3">
                            <label className="form-label">PIN</label>
                            <input type="text" className="form-control form-control-lg text-center" placeholder="Enter PIN" required value={clockOut.pin} onChange={(e) => setClockOut((p) => ({ ...p, pin: e.target.value }))} />
                        </div>
                        <button type="submit" className="btn btn-outline-secondary w-100 btn-lg"><i className="bi bi-box-arrow-up-right me-2"></i>Clock Out</button>
                    </form>

                    <p className="text-center mt-3 mb-0"><a href="/login" className="text-muted small">Admin Login</a></p>
                </div>
            </div>
        </div>
    );
}
