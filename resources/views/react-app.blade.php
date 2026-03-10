<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HRIS App</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/hris.css') }}" rel="stylesheet">
</head>
<body>
    <div id="react-root"></div>
    @php
        $reactUser = null;
        if (auth()->check()) {
            $reactUser = [
                'id' => auth()->user()->id,
                'fullName' => auth()->user()->full_name ?? auth()->user()->name ?? auth()->user()->username ?? 'User',
                'name' => auth()->user()->name,
                'username' => auth()->user()->username,
                'email' => auth()->user()->email,
                'role' => ucfirst(optional(auth()->user()->roles->first())->name ?? 'User'),
                'photoUrl' => auth()->user()->photo_url ? asset('storage/' . auth()->user()->photo_url) : (auth()->user()->avatar_url ? asset('storage/' . auth()->user()->avatar_url) : null),
                'hasEmployeeRole' => auth()->user()->hasRole('employee'),
                'employee' => auth()->user()->employee ? [
                    'fullName' => auth()->user()->employee->full_name,
                    'employeeId' => auth()->user()->employee->employee_id,
                ] : null,
            ];
        }

        $reactNotifications = collect($recentNotifications ?? [])->map(function ($n) {
            return [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'url' => $n->data['url'] ?? null,
                'readAt' => $n->read_at,
                'createdAtHuman' => optional($n->created_at)->diffForHumans(),
            ];
        })->values()->all();

        $hrisContext = [
            'csrfToken' => csrf_token(),
            'user' => $reactUser,
            'flash' => [
                'success' => session('success'),
                'error' => session('error'),
            ],
            'notificationUnreadCount' => $notificationUnreadCount ?? 0,
            'recentNotifications' => $reactNotifications,
            'routes' => [
                'profileShow' => auth()->check() ? route('profile.show') : null,
                'profileEdit' => auth()->check() ? route('profile.edit') : null,
                'profileChangePassword' => auth()->check() ? route('profile.change-password') : null,
                'profileUpdate' => auth()->check() ? route('profile.update') : null,
                'profileChangePasswordUpdate' => auth()->check() ? route('profile.change-password.update') : null,
                'logout' => auth()->check() ? route('logout') : null,
                'markAllRead' => auth()->check() ? route('notifications.mark-all-read') : null,
                'markReadBase' => auth()->check() ? url('notifications') : null,
                'timeClock' => route('time-clock.index'),
                'dashboard' => auth()->check() ? (auth()->user()->hasRole('employee') ? route('ess.dashboard') : route('dashboard')) : '/',
            ],
        ];
    @endphp
    <script>
        window.__HRIS_CONTEXT__ = @json($hrisContext);
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>