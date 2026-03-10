<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Employee Portal') - HRIS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="{{ asset('css/hris.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-gray-100 {{ $errors->any() ? 'validation-failed' : '' }}" data-flash-success="{{ session('success') }}" data-flash-error="{{ session('error') }}">
    <div class="d-flex">
        <aside id="sidebar" class="sidebar position-fixed text-white shadow-lg">
            <div class="p-3 border-bottom border-white border-opacity-25">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <a href="{{ route('ess.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none flex-grow-1 min-w-0">
                        <img src="{{ asset('images/logo.png') }}" alt="HRIS" class="sidebar-logo flex-shrink-0" onerror="this.style.display='none'">
                        <small class="text-white-50" style="word-wrap: break-word; line-height: 1.2;">Employee Portal</small>
                    </a>
                    <button class="btn btn-sm btn-light d-lg-none flex-shrink-0" id="sidebarClose" type="button"><i class="bi bi-x-lg"></i></button>
                </div>
            </div>
            <div class="sidebar-nav-scroll">
            <nav class="nav flex-column py-2">
                <a class="nav-link text-white py-3 {{ request()->routeIs('ess.dashboard') ? 'active' : '' }}" href="{{ route('ess.dashboard') }}">
                    <i class="bi bi-grid-1x2 me-2"></i>Dashboard
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('ess.payslips*') ? 'active' : '' }}" href="{{ route('ess.payslips') }}">
                    <i class="bi bi-wallet2 me-2"></i>My Payslips
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('ess.leave-requests*') ? 'active' : '' }}" href="{{ route('ess.leave-requests.index') }}">
                    <i class="bi bi-calendar-check me-2"></i>Leave Requests
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('ess.attendance') ? 'active' : '' }}" href="{{ route('ess.attendance') }}">
                    <i class="bi bi-clock-history me-2"></i>My Attendance
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('ess.profile*') ? 'active' : '' }}" href="{{ route('ess.profile.show') }}">
                    <i class="bi bi-person me-2"></i>My Profile
                </a>
                <a class="nav-link text-white py-3 {{ request()->routeIs('ess.announcements') ? 'active' : '' }}" href="{{ route('ess.announcements') }}">
                    <i class="bi bi-megaphone me-2"></i>Announcements
                </a>
            </nav>
            </div>
        </aside>
        <div id="mainContent" class="flex-grow-1">
            <header class="bg-white shadow-sm sticky-top">
                <div class="d-flex justify-content-between align-items-center px-4 py-3 flex-wrap gap-2">
                    <button class="btn btn-outline-secondary d-lg-none" id="sidebarToggle" type="button"><i class="bi bi-list"></i></button>
                    <h6 class="mb-0 d-none d-lg-block flex-grow-1">@yield('page-title', 'Employee Portal')</h6>
                    @if(auth()->user()->employee ?? null)
                    <button type="button" class="btn btn-outline-primary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#timeClockModal">
                        <i class="bi bi-stopwatch me-1"></i>Time Clock
                    </button>
                    @endif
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
                                <a class="dropdown-item {{ $n->read_at ? '' : 'bg-light' }}" href="#" onclick="event.preventDefault(); document.getElementById('notif-form-ess-{{ $n->id }}').submit();">
                                    <div class="small text-muted">{{ $n->created_at->diffForHumans() }}</div>
                                    <strong>{{ $n->title }}</strong>
                                    @if($n->message)<div class="small">{{ Str::limit($n->message, 60) }}</div>@endif
                                </a>
                                <form id="notif-form-ess-{{ $n->id }}" action="{{ route('notifications.mark-read', $n) }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                            @empty
                            <li class="dropdown-item text-muted">No notifications</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-link text-dark text-decoration-none dropdown-toggle d-flex align-items-center gap-2 py-2" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(auth()->user()->photo_url ?? null)
                                <img src="{{ asset('storage/' . auth()->user()->photo_url) }}" alt="" class="rounded-circle object-fit-cover" style="width: 32px; height: 32px;">
                            @else
                                <span class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px; font-size: 0.9rem;"><i class="bi bi-person"></i></span>
                            @endif
                            <span class="d-none d-md-inline">{{ auth()->user()->full_name ?? auth()->user()->name ?? auth()->user()->username ?? 'User' }}</span>
                            <span class="badge bg-info">Employee</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="{{ route('ess.profile.show') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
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
    @if(auth()->user()->employee ?? null)
    {{-- Time Clock Modal --}}
    <div class="modal fade" id="timeClockModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-stopwatch me-2"></i>Time Clock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="timeClockStatus" class="mb-3">
                        @if($todayAttendance ?? null)
                            @if($todayAttendance->time_out)
                                <div class="alert alert-info mb-0">
                                    <strong>Clocked out for today</strong><br>
                                    Time In: {{ \Carbon\Carbon::parse($todayAttendance->time_in)->format('g:i A') }}<br>
                                    Time Out: {{ \Carbon\Carbon::parse($todayAttendance->time_out)->format('g:i A') }}<br>
                                    Total: {{ $todayAttendance->total_hours ?? '—' }} hrs
                                    @if(($todayAttendance->overtime_hours ?? 0) > 0)
                                        <br>Overtime: {{ $todayAttendance->overtime_hours }} hrs
                                    @endif
                                </div>
                            @else
                                <div class="alert alert-success mb-0">
                                    <strong>Clocked in</strong> at {{ \Carbon\Carbon::parse($todayAttendance->time_in)->format('g:i A') }}
                                </div>
                            @endif
                        @else
                            <p class="text-muted mb-0">Not clocked in today.</p>
                        @endif
                    </div>
                    <div class="d-flex gap-2">
                        @if(!($todayAttendance ?? null))
                            <button type="button" class="btn btn-success flex-grow-1" id="btnClockIn">
                                <i class="bi bi-box-arrow-in-down-right me-2"></i>Time In
                            </button>
                        @elseif(!($todayAttendance->time_out ?? null))
                            <button type="button" class="btn btn-outline-secondary flex-grow-1" id="btnClockOut">
                                <i class="bi bi-box-arrow-up-right me-2"></i>Time Out
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/hris.js') }}"></script>
    @if(auth()->user()->employee ?? null)
    <script src="{{ asset('js/ess-time-clock.js') }}"></script>
    @endif
    @stack('scripts')
</body>
</html>
