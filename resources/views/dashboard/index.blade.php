@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<link href="{{ asset('css/ess-dashboard.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="dashboard-header">
    <div class="dashboard-title-section">
        <h1><i class="bi bi-grid-1x2 title-icon"></i>Dashboard</h1>
        <p class="date-text">{{ now()->format('l, F j, Y') }}</p>
    </div>
</div>

@if(isset($metrics['leaves_pending_list']) && $metrics['leaves_pending_list']->isNotEmpty())
<div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
    <i class="bi bi-exclamation-triangle me-2 fs-4"></i>
    <div>
        <strong>Pending Leave Requests:</strong>
        @foreach($metrics['leaves_pending_list']->take(5) as $l)
            <a href="{{ route('employee-leaves.show', $l) }}">{{ optional($l->employee)->full_name }}</a> ({{ optional($l->start_date)->format('M d') }}){{ !$loop->last ? ', ' : '' }}
        @endforeach
        @if($metrics['pending_leaves'] > 5)
            <span class="text-muted">+{{ $metrics['pending_leaves'] - 5 }} more</span>
        @endif
    </div>
    <a href="{{ route('employee-leaves.index') }}?status=pending" class="btn btn-sm btn-warning ms-auto">View All</a>
</div>
@endif

@if(isset($metrics['missing_attendance_count']) && $metrics['missing_attendance_count'] > 0)
<div class="alert alert-info d-flex align-items-center mb-3" role="alert">
    <i class="bi bi-clock-history me-2 fs-4"></i>
    <div><strong>{{ $metrics['missing_attendance_count'] }}</strong> active employees have no attendance recorded today.</div>
    <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-info ms-auto">View Attendance</a>
</div>
@endif

@if(isset($metrics['expiring_documents_count']) && $metrics['expiring_documents_count'] > 0)
<div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
    <i class="bi bi-exclamation-triangle me-2 fs-4"></i>
    <div><strong>{{ $metrics['expiring_documents_count'] }}</strong> document(s) expiring in the next 90 days.</div>
    <a href="{{ route('compliance.expiring-documents') }}" class="btn btn-sm btn-warning ms-auto">View Compliance</a>
</div>
@endif

{{-- Top row: 4 metric cards (left border design) --}}
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="dashboard-metric-card">
            <div class="card-accent blue"></div>
            <div class="card-body-inner">
                <div class="card-icon-wrap blue">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="card-label">Total Employees</div>
                    <div class="card-value">{{ number_format($metrics['employee_count']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="dashboard-metric-card">
            <div class="card-accent green"></div>
            <div class="card-body-inner">
                <div class="card-icon-wrap green">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="card-label">Present Today</div>
                    <div class="card-value">{{ number_format($metrics['present_today']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="dashboard-metric-card">
            <div class="card-accent amber"></div>
            <div class="card-body-inner">
                <div class="card-icon-wrap amber">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div>
                    <div class="card-label">On Leave</div>
                    <div class="card-value">{{ number_format($metrics['on_leave_today']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="dashboard-metric-card">
            <div class="card-accent red"></div>
            <div class="card-body-inner">
                <div class="card-icon-wrap red">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div>
                    <div class="card-label">Pending Approvals</div>
                    <div class="card-value">{{ number_format($metrics['pending_approvals']) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Row: Recent Time Logs, Pending Leave Requests, Quick Stats --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="dashboard-list-card">
            <div class="card-accent green"></div>
            <div class="card-body-inner">
                <div class="card-header">Recent Time Logs</div>
                <table class="card-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($metrics['recent_time_logs'] ?? [] as $log)
                        <tr>
                            <td>{{ $log['name'] }}</td>
                            <td><span class="badge-{{ strtolower($log['type']) }}">{{ $log['type'] }}</span></td>
                            <td>{{ $log['time'] }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-muted text-center py-3">No time logs today</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-list-card">
            <div class="card-accent amber"></div>
            <div class="card-body-inner">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Pending Leave Requests</span>
                    <a href="{{ route('employee-leaves.index') }}?status=pending" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <table class="card-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($metrics['leaves_pending_list'] ?? [] as $l)
                        <tr>
                            <td><a href="{{ route('employee-leaves.show', $l) }}">{{ optional($l->employee)->full_name }}</a></td>
                            <td>{{ optional($l->leaveType)->name ?? '—' }}</td>
                            <td>
                                @if($l->start_date->format('Y-m-d') === $l->end_date->format('Y-m-d'))
                                    {{ $l->start_date->format('M j') }}
                                @else
                                    {{ $l->start_date->format('M j') }} – {{ $l->end_date->format('M j') }}
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-muted text-center py-3">No pending requests</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-list-card">
            <div class="card-accent blue"></div>
            <div class="card-body-inner">
                <div class="card-header">Quick Stats</div>
                <table class="card-table">
                    <thead>
                        <tr>
                            <th>Metric</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Absence Rate Today</td>
                            <td class="text-end"><strong class="text-{{ ($metrics['absence_rate'] ?? 0) > 20 ? 'danger' : 'secondary' }}">{{ $metrics['absence_rate'] ?? 0 }}%</strong></td>
                        </tr>
                        <tr>
                            <td>Payroll Period</td>
                            <td class="text-end"><strong>{{ $metrics['payroll_summary']['period_name'] ?? '—' }}</strong></td>
                        </tr>
                        <tr>
                            <td>Net Payroll (Latest)</td>
                            <td class="text-end"><strong>₱{{ number_format($metrics['payroll_summary']['total_net'] ?? 0, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Row: Calendar | Birthdays This Month --}}
@php
    $calStart = $calDate->copy()->startOfMonth();
    $calEnd = $calDate->copy()->endOfMonth();
    $calDaysInMonth = $calEnd->day;
    $calFirstWeekday = $calStart->dayOfWeek;
    $birthdayDays = collect($birthdaysThisMonth ?? [])->map(function ($e) { return optional($e->birth_date)->day; })->filter()->toArray();
    $holidayDays = collect($holidaysThisMonth ?? [])->map(function ($h) { return optional($h->date)->day; })->filter()->toArray();
    $leaveDays = $leaveDaysThisMonth ?? [];
@endphp
<div class="row g-4 mb-4">
    <div class="col-md-7">
        <div class="dashboard-list-card h-100">
            <div class="card-accent green"></div>
            <div class="card-body-inner">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-calendar3"></i>
                        <span>{{ $calDate->format('F Y') }}</span>
                    </div>
                    <div class="ess-calendar-nav d-flex align-items-center gap-1">
                        <a href="{{ $prevUrl }}" class="btn btn-sm btn-outline-secondary" title="Previous month"><i class="bi bi-chevron-left"></i></a>
                        @if($isViewingCurrentMonth)
                            <span class="btn btn-sm btn-outline-secondary disabled" title="Current month"><i class="bi bi-calendar-check"></i></span>
                        @else
                            <a href="{{ $todayUrl }}" class="btn btn-sm btn-outline-primary" title="Go to current month">Today</a>
                        @endif
                        <a href="{{ $nextUrl }}" class="btn btn-sm btn-outline-secondary" title="Next month"><i class="bi bi-chevron-right"></i></a>
                    </div>
                </div>
                <div class="ess-calendar">
                    <div class="ess-calendar-weekdays">
                        <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
                    </div>
                    <div class="ess-calendar-days">
                        @for ($i = 0; $i < $calFirstWeekday; $i++)
                            <span class="ess-calendar-day empty"></span>
                        @endfor
                        @for ($d = 1; $d <= $calDaysInMonth; $d++)
                            @php
                                $isHoliday = in_array($d, $holidayDays);
                                $isLeave = in_array($d, $leaveDays);
                                $isBirthday = in_array($d, $birthdayDays);
                                $isToday = $isViewingCurrentMonth && $d == now()->day;
                                $classes = [];
                                if ($isHoliday) $classes[] = 'holiday';
                                if ($isLeave) $classes[] = 'leave';
                                if ($isBirthday) $classes[] = 'birthday';
                                if ($isToday) $classes[] = 'today';
                                $dayLabels = [];
                                if ($isHoliday) {
                                    $hol = collect($holidaysThisMonth ?? [])->first(function ($h) use ($d) { return optional($h->date)->day == $d; });
                                    $dayLabels[] = $hol ? $hol->name : 'Holiday';
                                }
                                if ($isLeave) $dayLabels[] = 'Leave';
                                if ($isBirthday) $dayLabels[] = 'Birthday';
                                $dayTitle = implode(' · ', $dayLabels);
                            @endphp
                            <span class="ess-calendar-day {{ implode(' ', $classes) }}" @if(!empty($dayTitle)) title="{{ $dayTitle }}" @endif>
                                <span class="day-num">{{ $d }}</span>
                                @if(!empty($dayLabels))
                                    <span class="day-label">{{ implode(', ', $dayLabels) }}</span>
                                @endif
                            </span>
                        @endfor
                    </div>
                </div>
                <div class="ess-calendar-legend mt-2 small text-muted">
                    <span class="d-inline-block me-3"><span class="legend-dot today"></span> Today</span>
                    <span class="d-inline-block me-3"><span class="legend-dot holiday"></span> Holiday</span>
                    <span class="d-inline-block me-3"><span class="legend-dot leave"></span> On Leave</span>
                    <span class="d-inline-block"><span class="legend-dot birthday"></span> Birthday</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="dashboard-list-card ess-birthday-card h-100">
            <div class="card-accent amber"></div>
            <div class="card-body-inner">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-balloon-heart me-2"></i>Birthdays in {{ $calDate->format('F') }}</span>
                    <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <table class="card-table">
                    <tbody>
                        @foreach($birthdaysThisMonth ?? [] as $emp)
                        <tr>
                            <td>{{ $emp->full_name }}</td>
                            <td class="text-end">{{ optional($emp->birth_date)->format('M j') }}</td>
                        </tr>
                        @endforeach
                        @if(empty($birthdaysThisMonth) || count($birthdaysThisMonth) === 0)
                        <tr>
                            <td colspan="2" class="text-muted text-center py-3">No birthdays in {{ $calDate->format('F') }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
