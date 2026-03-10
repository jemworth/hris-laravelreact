import React from 'react';

const STATUS_OPTIONS = ['Present', 'Absent', 'Leave', 'Half-day', 'Late', 'Official Travel'];

export default function DayEditModal({
    isOpen,
    selectedDate,
    monthValue,
    employees,
    records,
    onClose,
    onRecordChange,
    onPopulate,
    onClearTime,
    onDeleteAll,
    onSave,
    saving,
}) {
    if (!isOpen) return null;

    return (
        <>
            <div className="modal-backdrop fade show"></div>
            <div className="modal d-block" tabIndex="-1" role="dialog" aria-modal="true">
                <div className="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                    <div className="modal-content">
                        <div className="modal-header">
                            <h5 className="modal-title">Edit Attendance - {selectedDate || ''}</h5>
                            <button type="button" className="btn-close" onClick={onClose}></button>
                        </div>
                        <div className="modal-body">
                            <div className="table-responsive">
                                <table className="table table-sm table-hover mb-0">
                                    <thead className="table-light">
                                        <tr>
                                            <th>Employee</th>
                                            <th style={{ width: 120 }}>Time In</th>
                                            <th style={{ width: 120 }}>Time Out</th>
                                            <th style={{ width: 140 }}>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {employees.map((employee) => {
                                            const row = records[String(employee.id)] || { time_in: '', time_out: '', status: 'Present' };
                                            const name = employee.name || [employee.first_name, employee.middle_name, employee.last_name].filter(Boolean).join(' ') || `Employee #${employee.id}`;
                                            const position = employee.position || '';
                                            return (
                                                <tr key={employee.id}>
                                                    <td>
                                                        {name}
                                                        <br />
                                                        <small className="text-muted">{position}</small>
                                                    </td>
                                                    <td>
                                                        <input
                                                            type="time"
                                                            className="form-control form-control-sm"
                                                            value={row.time_in || ''}
                                                            onChange={(e) => onRecordChange(employee.id, 'time_in', e.target.value)}
                                                        />
                                                    </td>
                                                    <td>
                                                        <input
                                                            type="time"
                                                            className="form-control form-control-sm"
                                                            value={row.time_out || ''}
                                                            onChange={(e) => onRecordChange(employee.id, 'time_out', e.target.value)}
                                                        />
                                                    </td>
                                                    <td>
                                                        <select
                                                            className="form-select form-select-sm"
                                                            value={row.status || 'Present'}
                                                            onChange={(e) => onRecordChange(employee.id, 'status', e.target.value)}
                                                        >
                                                            {STATUS_OPTIONS.map((status) => (
                                                                <option key={status} value={status}>{status}</option>
                                                            ))}
                                                        </select>
                                                    </td>
                                                </tr>
                                            );
                                        })}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div className="modal-footer justify-content-between">
                            <div className="d-flex gap-2 flex-wrap">
                                <button type="button" className="btn btn-outline-secondary" onClick={onPopulate}>
                                    <i className="bi bi-arrow-repeat me-1"></i> Populate Time-IN and Time-OUT
                                </button>
                                <button type="button" className="btn btn-outline-secondary" onClick={onClearTime}>
                                    <i className="bi bi-x-circle me-1"></i> Clear Time In and Time Out
                                </button>
                                <button type="button" className="btn btn-outline-danger" onClick={() => onDeleteAll(selectedDate, monthValue)}>
                                    <i className="bi bi-trash-fill me-1"></i> Delete All Logs
                                </button>
                            </div>
                            <div>
                                <button type="button" className="btn btn-secondary" onClick={onClose}>Close</button>
                                <button type="button" className="btn btn-primary" onClick={() => onSave(selectedDate, monthValue)} disabled={saving}>
                                    {saving ? 'Saving...' : 'Save All'}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
