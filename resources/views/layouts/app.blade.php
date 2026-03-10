<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HRIS') - Human Resource Information System</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- compiled Tailwind CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="{{ asset('css/hris.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-gray-100 {{ $errors->any() ? 'validation-failed' : '' }}" data-flash-success="{{ session('success') }}" data-flash-error="{{ session('error') }}" data-open-modal="{{ session('open_modal', '') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
    <div id="react-root"></div>
    <div class="d-flex">
        <aside id="sidebar" class="sidebar position-fixed text-white shadow-lg">
            <div class="p-3 border-bottom border-white border-opacity-25">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <a href="{{ auth()->user()->hasRole('employee') ? route('ess.dashboard') : route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none flex-grow-1 min-w-0">
                        <img src="{{ asset('images/logo.png') }}" alt="HRIS" class="sidebar-logo flex-shrink-0" onerror="this.style.display='none'">
                        <small class="text-white-50" style="word-wrap: break-word; line-height: 1.2;">Human Resource Information System</small>
                    </a>
                    <button class="btn btn-sm btn-light d-lg-none flex-shrink-0" id="sidebarClose" type="button"><i class="bi bi-x-lg"></i></button>
                </div>
            </div>
            <div class="sidebar-nav-scroll">
            <nav class="nav flex-column py-2">
                @role('employee')
                <a class="nav-link text-white py-3" href="{{ route('ess.dashboard') }}">
                    <i class="bi bi-person-badge me-2"></i>Employee Portal
                </a>
                @else
                <a class="nav-link text-white py-3 {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2 me-2"></i>Dashboard
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('employees*') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                    <i class="bi bi-people me-2"></i>Employees
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('departments*') ? 'active' : '' }}" href="{{ route('departments.index') }}">
                    <i class="bi bi-building me-2"></i>Departments
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('positions*') ? 'active' : '' }}" href="{{ route('positions.index') }}">
                    <i class="bi bi-briefcase me-2"></i>Positions
                </a>
                <div class="sidebar-menu-group {{ request()->routeIs('sss-ranges*', 'philhealth-ranges*', 'pagibig-ranges*') ? 'open' : '' }}">
                    <button type="button" class="sidebar-menu-btn w-100 text-start text-white border-0 py-3 px-3 bg-transparent d-flex align-items-center" data-toggle="contributionsCollapse">
                        <i class="bi bi-bank me-2"></i>Government Contributions
                        <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                    </button>
                    <div id="contributionsCollapse" class="sidebar-collapse {{ request()->routeIs('sss-ranges*', 'philhealth-ranges*', 'pagibig-ranges*') ? 'show' : '' }}">
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('sss-ranges*') ? 'active' : '' }}" href="{{ route('sss-ranges.index') }}"><i class="bi bi-cash-stack me-2"></i>SSS Ranges</a>
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('philhealth-ranges*') ? 'active' : '' }}" href="{{ route('philhealth-ranges.index') }}"><i class="bi bi-heart-pulse me-2"></i>PhilHealth Ranges</a>
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('pagibig-ranges*') ? 'active' : '' }}" href="{{ route('pagibig-ranges.index') }}"><i class="bi bi-house-heart me-2"></i>Pag-IBIG Ranges</a>
                    </div>
                </div>
                <a class="nav-link text-white py-3 {{ request()->routeIs('leave-types*') ? 'active' : '' }}" href="{{ route('leave-types.index') }}">
                    <i class="bi bi-calendar-minus me-2"></i>Leave Types
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('employee-leaves*') ? 'active' : '' }}" href="{{ route('employee-leaves.index') }}">
                    <i class="bi bi-calendar-check me-2"></i>Leave Requests
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('leave-balances*') ? 'active' : '' }}" href="{{ route('leave-balances.index') }}">
                    <i class="bi bi-wallet2 me-2"></i>Leave Balances
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('shifts*') ? 'active' : '' }}" href="{{ route('shifts.index') }}">
                    <i class="bi bi-clock me-2"></i>Shifts
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('attendance*') ? 'active' : '' }}" href="{{ route('attendance.index') }}">
                    <i class="bi bi-clock-history me-2"></i>Attendance
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('dtr*') ? 'active' : '' }}" href="{{ route('dtr.index') }}">
                    <i class="bi bi-file-earmark-text me-2"></i>DTR Print
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('holidays*') ? 'active' : '' }}" href="{{ route('holidays.index') }}">
                    <i class="bi bi-calendar-event me-2"></i>Holidays
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('allowance-types*') ? 'active' : '' }}" href="{{ route('allowance-types.index') }}">
                    <i class="bi bi-plus-circle me-2"></i>Allowances
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('deduction-types*') ? 'active' : '' }}" href="{{ route('deduction-types.index') }}">
                    <i class="bi bi-dash-circle me-2"></i>Deductions
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('payroll-periods*', 'payroll*') ? 'active' : '' }}" href="{{ route('payroll-periods.index') }}">
                    <i class="bi bi-calendar-range me-2"></i>Payroll Periods
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('job-postings*') ? 'active' : '' }}" href="{{ route('job-postings.index') }}">
                    <i class="bi bi-person-workspace me-2"></i>Job Postings
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('announcements*') ? 'active' : '' }}" href="{{ route('announcements.index') }}">
                    <i class="bi bi-megaphone me-2"></i>Announcements
                </a>
                <div class="sidebar-menu-group {{ request()->routeIs('performance-goals*', 'performance-reviews*') ? 'open' : '' }}">
                    <button type="button" class="sidebar-menu-btn w-100 text-start text-white border-0 py-3 px-3 bg-transparent d-flex align-items-center" data-toggle="performanceCollapse">
                        <i class="bi bi-graph-up me-2"></i>Performance
                        <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                    </button>
                    <div id="performanceCollapse" class="sidebar-collapse {{ request()->routeIs('performance-goals*', 'performance-reviews*') ? 'show' : '' }}">
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('performance-goals*') ? 'active' : '' }}" href="{{ route('performance-goals.index') }}"><i class="bi bi-bullseye me-2"></i>Goals</a>
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('performance-reviews*') ? 'active' : '' }}" href="{{ route('performance-reviews.index') }}"><i class="bi bi-clipboard-check me-2"></i>Reviews</a>
                    </div>
                </div>
                <a class="nav-link text-white py-3 {{ request()->routeIs('trainings*') ? 'active' : '' }}" href="{{ route('trainings.index') }}">
                    <i class="bi bi-mortarboard me-2"></i>Training
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('assets*') ? 'active' : '' }}" href="{{ route('assets.index') }}">
                    <i class="bi bi-laptop me-2"></i>Assets
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('compliance*') ? 'active' : '' }}" href="{{ route('compliance.expiring-documents') }}">
                    <i class="bi bi-shield-exclamation me-2"></i>Compliance
                </a>
                <div class="sidebar-menu-group {{ request()->routeIs('chart-of-accounts*', 'journal-entries*') ? 'open' : '' }}">
                    <button type="button" class="sidebar-menu-btn w-100 text-start text-white border-0 py-3 px-3 bg-transparent d-flex align-items-center" data-toggle="accountingCollapse">
                        <i class="bi bi-journal-bookmark me-2"></i>Accounting
                        <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                    </button>
                    <div id="accountingCollapse" class="sidebar-collapse {{ request()->routeIs('chart-of-accounts*', 'journal-entries*') ? 'show' : '' }}">
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('chart-of-accounts*') ? 'active' : '' }}" href="{{ route('chart-of-accounts.index') }}"><i class="bi bi-list-ul me-2"></i>Chart of Accounts</a>
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('journal-entries*') ? 'active' : '' }}" href="{{ route('journal-entries.index') }}"><i class="bi bi-journal-text me-2"></i>Journal Entries</a>
                    </div>
                </div>
                <div class="sidebar-menu-group {{ request()->routeIs('reports*') ? 'open' : '' }}">
                    <button type="button" class="sidebar-menu-btn w-100 text-start text-white border-0 py-3 px-3 bg-transparent d-flex align-items-center" data-toggle="reportsCollapse">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i>Reports
                        <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                    </button>
                    <div id="reportsCollapse" class="sidebar-collapse {{ request()->routeIs('reports*') ? 'show' : '' }}">
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('reports.index') ? 'active' : '' }}" href="{{ route('reports.index') }}"><i class="bi bi-list me-2"></i>All Reports</a>
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('reports.employee-demographics') ? 'active' : '' }}" href="{{ route('reports.employee-demographics') }}"><i class="bi bi-people me-2"></i>Demographics</a>
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('reports.attendance-summary') ? 'active' : '' }}" href="{{ route('reports.attendance-summary') }}"><i class="bi bi-clock-history me-2"></i>Attendance</a>
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('reports.leave-utilization') ? 'active' : '' }}" href="{{ route('reports.leave-utilization') }}"><i class="bi bi-calendar-minus me-2"></i>Leave</a>
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('reports.payroll-register') ? 'active' : '' }}" href="{{ route('reports.payroll-register') }}"><i class="bi bi-cash-stack me-2"></i>Payroll</a>
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('reports.tax-contributions') ? 'active' : '' }}" href="{{ route('reports.tax-contributions') }}"><i class="bi bi-bank me-2"></i>Tax</a>
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('reports.performance-trends') ? 'active' : '' }}" href="{{ route('reports.performance-trends') }}"><i class="bi bi-graph-up-arrow me-2"></i>Performance</a>
                    </div>
                </div>
                @canany(['manage users', 'manage roles', 'manage permissions'])
                <div class="sidebar-menu-group {{ request()->routeIs('users*', 'roles*', 'permissions*') ? 'open' : '' }}">
                    <button type="button" class="sidebar-menu-btn w-100 text-start text-white border-0 py-3 px-3 bg-transparent d-flex align-items-center" data-toggle="systemCollapse">
                        <i class="bi bi-gear me-2"></i>System
                        <i class="bi bi-chevron-down ms-auto sidebar-chevron"></i>
                    </button>
                    <div id="systemCollapse" class="sidebar-collapse {{ request()->routeIs('users*', 'roles*', 'permissions*') ? 'show' : '' }}">
                        @can('manage users')
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('users*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-person-badge me-2"></i>Users</a>
                        @endcan
                        @can('manage roles')
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('roles*') ? 'active' : '' }}" href="{{ route('roles.index') }}"><i class="bi bi-shield-lock me-2"></i>Roles</a>
                        @endcan
                        @can('manage permissions')
                        <a class="nav-link text-white py-2 ps-5 {{ request()->routeIs('permissions*') ? 'active' : '' }}" href="{{ route('permissions.index') }}"><i class="bi bi-key me-2"></i>Permissions</a>
                        @endcan
                    </div>
                </div>
                @endcanany
                @role('admin')
                <a class="nav-link text-white py-3 {{ request()->routeIs('activity-log*') ? 'active' : '' }}" href="{{ route('activity-log.index') }}">
                    <i class="bi bi-journal-text me-2"></i>Audit Log
                </a>
                @endrole
                @endrole
            </nav>
            </div>
        </aside>
        <div id="mainContent" class="flex-grow-1">
            <header class="bg-white shadow-sm sticky-top">
                <div class="d-flex justify-content-between align-items-center px-4 py-3 flex-wrap gap-2">
                    <button class="btn btn-outline-secondary d-lg-none" id="sidebarToggle" type="button"><i class="bi bi-list"></i></button>
                    <h6 class="mb-0 d-none d-lg-block flex-grow-1">@yield('page-title', 'Dashboard')</h6>
                    @auth
                    <button type="button" class="btn btn-outline-primary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#timeClockModal">
                        <i class="bi bi-stopwatch me-1"></i>Time Clock
                    </button>
                    <div class="dropdown me-2">
                        <button class="btn btn-link text-dark text-decoration-none dropdown-toggle position-relative py-2" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell fs-5"></i>
                            @if(($notificationUnreadCount ?? 0) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $notificationUnreadCount > 9 ? '9+' : $notificationUnreadCount }}</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="notificationDropdown" style="min-width: 320px; max-height: 400px; overflow-y: auto;">
                            <li class="dropdown-header d-flex justify-content-between align-items-center">
                                <span>Notifications</span>
                                @if(($notificationUnreadCount ?? 0) > 0)
                                <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link p-0">Mark all read</button>
                                </form>
                                @endif
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            @forelse($recentNotifications ?? [] as $n)
                            <li>
                                <a class="dropdown-item {{ $n->read_at ? '' : 'bg-light' }}" href="#" onclick="event.preventDefault(); document.getElementById('notif-form-{{ $n->id }}').submit();">
                                    <div class="small text-muted">{{ $n->created_at->diffForHumans() }}</div>
                                    <strong>{{ $n->title }}</strong>
                                    @if($n->message)<div class="small">{{ Str::limit($n->message, 60) }}</div>@endif
                                </a>
                                <form id="notif-form-{{ $n->id }}" action="{{ route('notifications.mark-read', $n) }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                            @empty
                            <li class="dropdown-item text-muted">No notifications</li>
                            @endforelse
                        </ul>
                    </div>
                    @endauth
                    <div class="dropdown">
                        <button class="btn btn-link text-dark text-decoration-none dropdown-toggle d-flex align-items-center gap-2 py-2" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(auth()->user()->photo_url ?? null)
                                <img src="{{ asset('storage/' . auth()->user()->photo_url) }}" alt="" class="rounded-circle object-fit-cover" style="width: 32px; height: 32px;">
                            @else
                                <span class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; font-size: 0.9rem;"><i class="bi bi-person"></i></span>
                            @endif
                            <span class="d-none d-md-inline">{{ auth()->user()->full_name ?? auth()->user()->name ?? auth()->user()->username ?? 'User' }}</span>
                            <span class="badge bg-secondary">{{ ucfirst(optional(auth()->user()->roles->first())->name ?? 'User') }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-pencil me-2"></i>Edit Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.change-password') }}"><i class="bi bi-key me-2"></i>Change Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
            <main class="p-4 main-content">
                @yield('content')
            </main>
        </div>
    </div>
    <div id="sidebarOverlay" class="position-fixed top-0 start-0 w-100 h-100 bg-dark opacity-50 d-none"></div>

    @auth
    {{-- Time Clock Modal (same as ESS: modal + AJAX + toast) --}}
    <div class="modal fade" id="timeClockModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-stopwatch me-2"></i>Time Clock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="timeClockStatus" class="mb-3">
                        <p class="text-muted mb-0">Select employee first, then enter PIN to confirm.</p>
                    </div>
                    <div class="mb-3">
                        <label for="timeClockEmployee" class="form-label">Employee</label>
                        <select id="timeClockEmployee" class="form-select form-select-lg">
                            <option value="">-- Select Employee --</option>
                            @foreach($timeClockEmployees ?? [] as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->employee_id ?? $emp->id }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="timeClockPin" class="form-label">PIN</label>
                        <input type="text" id="timeClockPin" class="form-control form-control-lg text-center" placeholder="Enter PIN" autocomplete="off">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-success flex-grow-1" id="btnClockInPin">
                            <i class="bi bi-box-arrow-in-down-right me-2"></i>Time In
                        </button>
                        <button type="button" class="btn btn-outline-secondary flex-grow-1" id="btnClockOutPin">
                            <i class="bi bi-box-arrow-up-right me-2"></i>Time Out
                        </button>
                    </div>
                    <p class="text-center mt-3 mb-0">
                        <a href="{{ route('time-clock.index') }}" target="_blank" class="text-muted small">Open kiosk page</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/hris.js') }}"></script>
    @auth
    <script src="{{ asset('js/admin-time-clock.js') }}"></script>
    @endauth
    @stack('scripts')
</body>
</html>
