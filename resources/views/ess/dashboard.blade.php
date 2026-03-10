@extends('layouts.ess')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<link href="{{ asset('css/ess-dashboard.css') }}" rel="stylesheet">
@endpush

@section('content')

@php
    $birthDate = $employee->birth_date;
    $birthdayThisYear = $birthDate ? $birthDate->copy()->setYear(now()->year) : null;
    $daysUntilBirthday = $birthdayThisYear ? now()->startOfDay()->diffInDays($birthdayThisYear, false) : null;
    $isBirthdayToday = $birthdayThisYear && $birthdayThisYear->isToday();
@endphp

<div class="mb-4">
    <div class="card ess-welcome-card">
        <div class="card-body">
            <h5 class="card-title">Welcome, {{ $employee->full_name }}</h5>
            <p class="card-subtitle mb-0">
                {{ optional($employee->department)->name ?? '—' }} · {{ optional($employee->position)->name ?? '—' }}
            </p>
            @if($birthDate)
                <div class="mt-2">
                    @if($isBirthdayToday)
                        <span class="ess-birthday-badge ess-birthday-soon">
                            <i class="bi bi-gift-fill"></i>Happy Birthday!
                        </span>
                    @elseif($daysUntilBirthday !== null && $daysUntilBirthday >= 0 && $daysUntilBirthday <= 7)
                        <span class="ess-birthday-badge ess-birthday-soon">
                            <i class="bi bi-balloon-heart"></i>Birthday in {{ $daysUntilBirthday }} {{ $daysUntilBirthday == 1 ? 'day' : 'days' }} ({{ $birthDate->format('M j') }})
                        </span>
                    @else
                        <span class="ess-birthday-badge">
                            <i class="bi bi-calendar3"></i>Birthday: {{ $birthDate->format('F j') }}
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Row 1: Payslips, Leave Requests, Announcements --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="dashboard-list-card">
            <div class="card-accent blue"></div>
            <div class="card-body-inner">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Recent Payslips</span>
                    <a href="{{ route('ess.payslips') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <table class="card-table">
                    <tbody>
                        @foreach($payslips ?? [] as $p)
                        <tr>
                            <td>{{ optional($p->payrollPeriod)->name ?? '—' }}</td>
                            <td class="text-end"><a href="{{ route('ess.payslips.show', $p->id) }}" class="btn btn-sm btn-link p-0">View</a></td>
                        </tr>
                        @endforeach
                        @if(empty($payslips) || count($payslips) === 0)
                        <tr>
                            <td colspan="2" class="text-muted text-center py-3">No payslips yet</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-list-card">
            <div class="card-accent green"></div>
            <div class="card-body-inner">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Leave Requests</span>
                    <a href="{{ route('ess.leave-requests.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <table class="card-table">
                    <tbody>
                        @foreach($leaveRequests ?? [] as $lr)
                        <tr>
                            <td>{{ optional($lr->leaveType)->name ?? '—' }} · {{ optional($lr->start_date)->format('M d') }}</td>
                            <td>
                                @php $s = strtolower($lr->status ?? 'pending'); @endphp
                                <span class="badge bg-{{ $s === 'approved' ? 'success' : ($s === 'rejected' ? 'danger' : 'info') }}">{{ ucfirst($lr->status) }}</span>
                            </td>
                        </tr>
                        @endforeach
                        @if(empty($leaveRequests) || count($leaveRequests) === 0)
                        <tr>
                            <td colspan="2" class="text-muted text-center py-3">No leave requests</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-list-card">
            <div class="card-accent blue"></div>
            <div class="card-body-inner">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Announcements</span>
                    <a href="{{ route('ess.announcements') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <table class="card-table">
                    <tbody>
                        @foreach($announcements ?? [] as $a)
                        <tr>
                            <td colspan="2">
                                <strong>{{ $a->title }}</strong>
                                <div class="small text-muted">{{ optional($a->publish_date)->format('M d, Y') }}</div>
                            </td>
                        </tr>
                        @endforeach
                        @if(empty($announcements) || count($announcements) === 0)
                        <tr>
                            <td colspan="2" class="text-muted text-center py-3">No announcements</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Row 2: Calendar | Birthday card --}}
@php
    $calStart = $calDate->copy()->startOfMonth();
    $calEnd = $calDate->copy()->endOfMonth();
    $calDaysInMonth = $calEnd->day;
    $calFirstWeekday = $calStart->dayOfWeek; // 0=Sun, 6=Sat
    $birthdayDays = collect($birthdaysThisMonth ?? [])->map(function ($e) { return optional($e->birth_date)->day; })->filter()->toArray();
    $holidayDays = collect($holidaysThisMonth ?? [])->map(function ($h) { return optional($h->date)->day; })->filter()->toArray();
    $leaveDays = $leaveDaysThisMonth ?? [];
@endphp
<div class="row g-4 mb-4">
    <div class="col-md-7">
        <div class="dashboard-list-card">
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
        <div class="dashboard-list-card ess-birthday-card">
            <div class="card-accent amber"></div>
            <div class="card-body-inner">
                <div class="card-header">
                    <span><i class="bi bi-balloon-heart me-2"></i>Birthdays in {{ $calDate->format('F') }}</span>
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
