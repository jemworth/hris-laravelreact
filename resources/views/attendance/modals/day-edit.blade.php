<div class="modal fade" id="dayEditModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" action="{{ route('attendance.bulk-update') }}" id="dayEditForm">
                @csrf
                <input type="hidden" name="date" value="">
                <input type="hidden" name="month" value="">
                <div class="modal-header">
                    <h5 class="modal-title" id="dayEditTitle">Edit Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Employee</th>
                                    <th style="width:120px">Time In</th>
                                    <th style="width:120px">Time Out</th>
                                    <th style="width:120px">Status</th>
                                </tr>
                            </thead>
                            <tbody id="dayEditRecords">
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="button" class="btn btn-outline-secondary" id="populateAttendanceBtn" title="Fill all employees with Time In 8:00 AM, Time Out 5:00 PM, Status Present">
                            <i class="bi bi-arrow-repeat me-1"></i> Populate Time-IN and Time-OUT
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="clearAttendanceBtn" title="Clear all Time In and Time Out fields in form">
                            <i class="bi bi-x-circle me-1"></i> Clear Time In and Time Out
                        </button>
                        <button type="button" class="btn btn-outline-danger" id="deleteAllLogsBtn" title="Permanently delete all attendance records for this date">
                            <i class="bi bi-trash-fill me-1"></i> Delete All Logs
                        </button>
                    </div>
                    <div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save All</button>
                    </div>
                </div>
            </form>
            <form method="POST" action="{{ route('attendance.clear-date') }}" id="clearDateForm" class="d-none">
                @csrf
                <input type="hidden" name="date" id="clearDateInput" value="">
                <input type="hidden" name="month" id="clearMonthInput" value="">
            </form>
        </div>
    </div>
</div>
