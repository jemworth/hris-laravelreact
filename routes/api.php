<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Employee;
use App\Models\Department;
use App\Models\PayrollPeriod;
use App\Models\Announcement;
use App\Models\Position;
use App\Models\User;
use App\Models\Holiday;
use App\Models\Shift;
use App\Models\AllowanceType;
use App\Models\Applicant;
use App\Models\ApplicantInterview;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Attendance;
use App\Models\ChartOfAccount;
use App\Models\DeductionType;
use App\Models\EmployeeDocument;
use App\Models\EmployeeLeave;
use App\Models\JobPosting;
use App\Models\JournalEntry;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Models\OfferLetter;
use App\Models\PagibigContributionRange;
use App\Models\Payroll;
use App\Models\PerformanceGoal;
use App\Models\PerformanceReview;
use App\Models\PhilhealthContributionRange;
use App\Models\SssContributionRange;
use App\Models\Training;
use App\Services\EssService;
use App\Services\ShiftService;
use App\Services\SssRangeService;
use App\Services\TrainingService;
use App\Services\UserService;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API routes for React dashboard
Route::get('/employees', function () {
    return response()->json([
        'data' => Employee::limit(request('limit', 15))->get(['id', 'first_name', 'last_name', 'email', 'employment_status']),
        'count' => Employee::where('employment_status', 'Active')->count(),
    ]);
});

Route::get('/announcements', function () {
    $limit = (int) request('limit', 50);
    $search = trim((string) request('search', ''));
    $sortBy = (string) request('sort_by', 'created_at');
    $sortOrder = strtolower((string) request('sort_order', 'desc')) === 'asc' ? 'asc' : 'desc';

    $allowedSort = ['title', 'priority', 'publish_date', 'expiry_date', 'created_at'];
    if (!in_array($sortBy, $allowedSort, true)) {
        $sortBy = 'created_at';
    }

    $query = Announcement::query();

    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('content', 'like', "%{$search}%")
              ->orWhere('priority', 'like', "%{$search}%");
        });
    }

    $rows = $query
        ->orderBy($sortBy, $sortOrder)
        ->limit($limit)
        ->get(['id', 'title', 'content', 'priority', 'publish_date', 'expiry_date', 'is_published', 'created_at']);

    return response()->json([
        'data' => $rows,
        'filtered_count' => $rows->count(),
        'count' => Announcement::count(),
    ]);
});

Route::get('/departments', function () {
    return response()->json([
        'data' => Department::limit(request('limit', 15))->get(['id', 'name', 'description']),
        'count' => Department::count(),
    ]);
});

Route::get('/positions', function () {
    return response()->json([
        'data' => Position::with('department')->limit(request('limit', 50))->get(['id', 'name', 'department_id']),
        'count' => Position::count(),
    ]);
});

Route::get('/users', function () {
    return response()->json([
        'data' => User::with(['roles:id,name', 'employee:id,user_id,employee_id,first_name,middle_name,last_name'])
            ->limit(request('limit', 100))
            ->get(['id', 'username', 'name', 'full_name', 'email', 'status']),
        'count' => User::count(),
    ]);
});

Route::get('/users/{id}', function ($id) {
    $row = User::with(['roles:id,name', 'employee:id,user_id,employee_id,first_name,middle_name,last_name'])
        ->find($id, ['id', 'username', 'name', 'full_name', 'email', 'status']);

    if (! $row) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    return response()->json($row);
})->whereNumber('id');

Route::get('/holidays', function () {
    return response()->json([
        'data' => Holiday::limit(request('limit', 100))->get(['id', 'name', 'date', 'type']),
        'count' => Holiday::count(),
    ]);
});

Route::get('/shifts', function () {
    return response()->json([
        'data' => Shift::limit(request('limit', 100))->get(['id', 'name', 'start_time', 'end_time']),
        'count' => Shift::count(),
    ]);
});

Route::get('/payroll-periods', function () {
    return response()->json([
        'data' => PayrollPeriod::limit(request('limit', 1))->orderBy('id', 'desc')->get(['id', 'name', 'status', 'start_date', 'end_date']),
    ]);
});

Route::get('/trainings', function () {
    return response()->json([
        'data' => Training::withCount('employeeTrainings')
            ->limit(request('limit', 100))
            ->orderByDesc('id')
            ->get(),
        'count' => Training::count(),
    ]);
});

Route::get('/trainings/{id}', function ($id) {
    $row = Training::with(['employeeTrainings.employee'])->find($id);

    if (! $row) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    return response()->json($row);
})->whereNumber('id');

Route::post('/shifts', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i',
        'break_minutes' => 'nullable|integer|min:0|max:480',
        'is_night_shift' => 'boolean',
    ]);

    $validated['is_night_shift'] = $request->boolean('is_night_shift', false);
    $row = app(ShiftService::class)->create($validated);

    return response()->json($row, 201);
});

Route::put('/shifts/{id}', function (Request $request, $id) {
    $shift = Shift::find($id);
    if (! $shift) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i',
        'break_minutes' => 'nullable|integer|min:0|max:480',
        'is_night_shift' => 'boolean',
    ]);

    $validated['is_night_shift'] = $request->boolean('is_night_shift', false);
    $row = app(ShiftService::class)->update($shift, $validated);

    return response()->json($row);
})->whereNumber('id');

Route::delete('/shifts/{id}', function ($id) {
    $shift = Shift::find($id);
    if (! $shift) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    app(ShiftService::class)->delete($shift);

    return response()->json(['success' => true]);
})->whereNumber('id');

Route::post('/sss-ranges', function (Request $request) {
    $validated = $request->validate([
        'salary_min' => 'required|numeric|min:0',
        'salary_max' => 'required|numeric|min:0|gte:salary_min',
        'employee_contribution' => 'required|numeric|min:0',
        'employer_contribution' => 'required|numeric|min:0',
        'total_contribution' => 'required|numeric|min:0',
        'monthly_salary_credit' => 'nullable|numeric|min:0',
        'sort_order' => 'nullable|integer|min:0',
        'is_active' => 'boolean',
        'effective_from' => 'nullable|date',
        'effective_to' => 'nullable|date|after_or_equal:effective_from',
    ]);

    $validated['is_active'] = $request->boolean('is_active', true);
    $row = app(SssRangeService::class)->create($validated);

    return response()->json($row, 201);
});

Route::put('/sss-ranges/{id}', function (Request $request, $id) {
    $row = SssContributionRange::find($id);
    if (! $row) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    $validated = $request->validate([
        'salary_min' => 'required|numeric|min:0',
        'salary_max' => 'required|numeric|min:0|gte:salary_min',
        'employee_contribution' => 'required|numeric|min:0',
        'employer_contribution' => 'required|numeric|min:0',
        'total_contribution' => 'required|numeric|min:0',
        'monthly_salary_credit' => 'nullable|numeric|min:0',
        'sort_order' => 'nullable|integer|min:0',
        'is_active' => 'boolean',
        'effective_from' => 'nullable|date',
        'effective_to' => 'nullable|date|after_or_equal:effective_from',
    ]);

    $validated['is_active'] = $request->boolean('is_active', true);
    $updated = app(SssRangeService::class)->update($row, $validated);

    return response()->json($updated);
})->whereNumber('id');

Route::delete('/sss-ranges/{id}', function ($id) {
    $row = SssContributionRange::find($id);
    if (! $row) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    app(SssRangeService::class)->delete($row);

    return response()->json(['success' => true]);
})->whereNumber('id');

Route::post('/trainings', function (Request $request) {
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'provider' => 'nullable|string|max:150',
        'type' => 'nullable|string|max:50',
        'status' => 'nullable|string|max:30|in:scheduled,in_progress,completed,cancelled',
    ]);

    $row = app(TrainingService::class)->create($validated);

    return response()->json($row, 201);
});

Route::put('/trainings/{id}', function (Request $request, $id) {
    $training = Training::find($id);
    if (! $training) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'provider' => 'nullable|string|max:150',
        'type' => 'nullable|string|max:50',
        'status' => 'nullable|string|max:30|in:scheduled,in_progress,completed,cancelled',
    ]);

    $row = app(TrainingService::class)->update($training, $validated);

    return response()->json($row);
})->whereNumber('id');

Route::delete('/trainings/{id}', function ($id) {
    $training = Training::find($id);
    if (! $training) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    app(TrainingService::class)->delete($training);

    return response()->json(['success' => true]);
})->whereNumber('id');

Route::post('/trainings/{id}/employee-trainings', function (Request $request, $id) {
    $training = Training::find($id);
    if (! $training) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    $validated = $request->validate([
        'employee_ids' => 'required|array',
        'employee_ids.*' => 'required|integer|exists:employees,id',
    ]);

    $employeeIds = collect($validated['employee_ids'] ?? [])->flatten()->map(fn ($v) => (int) $v)->filter()->values()->all();
    $count = app(TrainingService::class)->assignEmployees($training, $employeeIds);

    return response()->json(['success' => true, 'assigned_count' => $count]);
})->whereNumber('id');

Route::delete('/trainings/{id}/employee-trainings/{employeeTrainingId}', function ($id, $employeeTrainingId) {
    $training = Training::find($id);
    if (! $training) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    $ok = app(TrainingService::class)->unassignEmployee((int) $employeeTrainingId);
    if (! $ok) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    return response()->json(['success' => true]);
})->whereNumber('id')->whereNumber('employeeTrainingId');

Route::post('/users', function (Request $request) {
    $validated = $request->validate([
        'username' => 'required|string|max:50|unique:users,username',
        'name' => 'required|string|max:150',
        'full_name' => 'nullable|string|max:150',
        'email' => 'nullable|email|max:255',
        'password' => 'required|string|min:6|confirmed',
        'status' => 'nullable|boolean',
        'roles' => 'nullable|array',
        'roles.*' => 'string|exists:roles,name',
        'employee_id' => 'nullable|exists:employees,id',
    ]);

    $validated['status'] = $request->boolean('status');
    $row = app(UserService::class)->create($validated);

    return response()->json($row->load(['roles:id,name', 'employee:id,user_id,employee_id,first_name,middle_name,last_name']), 201);
});

Route::put('/users/{id}', function (Request $request, $id) {
    $user = User::find($id);
    if (! $user) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    $validated = $request->validate([
        'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
        'name' => 'required|string|max:150',
        'full_name' => 'nullable|string|max:150',
        'email' => 'nullable|email|max:255',
        'password' => 'nullable|string|min:6|confirmed',
        'status' => 'nullable|boolean',
        'roles' => 'nullable|array',
        'roles.*' => 'string|exists:roles,name',
        'employee_id' => 'nullable|exists:employees,id',
    ]);

    $validated['status'] = $request->boolean('status');
    $row = app(UserService::class)->update($user, $validated);

    return response()->json($row->load(['roles:id,name', 'employee:id,user_id,employee_id,first_name,middle_name,last_name']));
})->whereNumber('id');

Route::delete('/users/{id}', function ($id) {
    $user = User::find($id);
    if (! $user) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    if (auth()->check() && (int) auth()->id() === (int) $user->id) {
        return response()->json(['message' => 'You cannot delete your own account.'], 422);
    }

    app(UserService::class)->delete($user);

    return response()->json(['success' => true]);
})->whereNumber('id');

Route::post('/time-clock/clock-in', function (Request $request) {
    $request->validate([
        'employee_id' => 'required|integer|exists:employees,id',
        'pin' => 'required|string|max:20',
    ]);

    $employee = app(EssService::class)->validateEmployeePin((int) $request->input('employee_id'), (string) $request->input('pin'));
    if (! $employee) {
        return response()->json(['success' => false, 'message' => 'Invalid PIN for selected employee.'], 400);
    }

    $attendance = app(EssService::class)->clockIn($employee, 'PIN');
    $timeIn = $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('g:i A') : null;

    return response()->json([
        'success' => true,
        'message' => "Clocked in successfully. Welcome, {$employee->full_name}!",
        'time_in' => $timeIn,
    ]);
});

Route::post('/time-clock/clock-out', function (Request $request) {
    $request->validate([
        'employee_id' => 'required|integer|exists:employees,id',
        'pin' => 'required|string|max:20',
    ]);

    $employee = app(EssService::class)->validateEmployeePin((int) $request->input('employee_id'), (string) $request->input('pin'));
    if (! $employee) {
        return response()->json(['success' => false, 'message' => 'Invalid PIN for selected employee.'], 400);
    }

    $attendance = app(EssService::class)->clockOut($employee, 'PIN');
    if (! $attendance) {
        return response()->json(['success' => false, 'message' => 'No clock-in record found for today. Please clock in first.'], 400);
    }

    $timeIn = $attendance->time_in ? \Carbon\Carbon::parse($attendance->time_in)->format('g:i A') : null;
    $timeOut = $attendance->time_out ? \Carbon\Carbon::parse($attendance->time_out)->format('g:i A') : null;

    return response()->json([
        'success' => true,
        'message' => "Clocked out successfully. Goodbye, {$employee->full_name}!",
        'time_in' => $timeIn,
        'time_out' => $timeOut,
        'total_hours' => $attendance->total_hours,
        'overtime_hours' => $attendance->overtime_hours ?? 0,
    ]);
});

Route::get('/permissions', function () {
    $limit = (int) request('limit', 3000);

    return response()->json([
        'data' => Permission::where('guard_name', 'web')
            ->with('roles:id,name')
            ->orderBy('name')
            ->limit($limit)
            ->get(['id', 'name', 'guard_name']),
        'count' => Permission::where('guard_name', 'web')->count(),
    ]);
});

Route::get('/permissions/{id}', function ($id) {
    $permission = Permission::where('guard_name', 'web')
        ->with('roles:id,name')
        ->find($id);

    if (! $permission) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    return response()->json($permission);
})->whereNumber('id');

Route::get('/roles', function () {
    $limit = (int) request('limit', 1000);

    return response()->json([
        'data' => Role::where('guard_name', 'web')
            ->with('permissions:id,name,guard_name')
            ->orderBy('name')
            ->limit($limit)
            ->get(['id', 'name', 'guard_name']),
        'count' => Role::where('guard_name', 'web')->count(),
    ]);
});

Route::get('/roles/{id}', function ($id) {
    $role = Role::where('guard_name', 'web')
        ->with('permissions:id,name,guard_name')
        ->find($id);

    if (! $role) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    return response()->json($role);
})->whereNumber('id');

Route::get('/dashboard', function () {
    return response()->json([
        'data' => [[
            'id' => 1,
            'name' => 'HRIS Dashboard',
            'employees' => Employee::count(),
            'departments' => Department::count(),
            'announcements' => Announcement::count(),
            'created_at' => now()->toDateTimeString(),
        ]],
    ]);
});

Route::get('/dashboard/{id}', function ($id) {
    return response()->json([
        'id' => (int) $id,
        'name' => 'HRIS Dashboard',
        'employees' => Employee::count(),
        'departments' => Department::count(),
        'announcements' => Announcement::count(),
        'generated_at' => now()->toDateTimeString(),
    ]);
});

Route::get('/vendor/pagination', function () {
    $variants = [
        [
            'id' => 'default',
            'label' => 'Default',
            'title' => 'Default Pagination',
            'blade_path' => 'resources/views/vendor/pagination/default.blade.php',
            'summary' => 'Basic pagination list with previous, next, and numbered links.',
            'notes' => 'Uses plain pagination classes and renders previous, number links, and next.',
            'is_simple' => false,
        ],
        [
            'id' => 'bootstrap-4',
            'label' => 'Bootstrap 4',
            'title' => 'Bootstrap 4 Pagination',
            'blade_path' => 'resources/views/vendor/pagination/bootstrap-4.blade.php',
            'summary' => 'Bootstrap pagination classes with active and disabled states.',
            'notes' => 'Uses Bootstrap page-item and page-link classes with active states.',
            'is_simple' => false,
        ],
        [
            'id' => 'semantic-ui',
            'label' => 'Semantic UI',
            'title' => 'Semantic UI Pagination',
            'blade_path' => 'resources/views/vendor/pagination/semantic-ui.blade.php',
            'summary' => 'Semantic UI menu-based pagination with chevron icons.',
            'notes' => 'Renders pagination inside a Semantic UI menu structure.',
            'is_simple' => false,
        ],
        [
            'id' => 'tailwind',
            'label' => 'Tailwind',
            'title' => 'Tailwind Pagination',
            'blade_path' => 'resources/views/vendor/pagination/tailwind.blade.php',
            'summary' => 'Responsive pagination with summary text and page links.',
            'notes' => 'Includes responsive compact mode and full mode with result summary.',
            'is_simple' => false,
        ],
        [
            'id' => 'simple-default',
            'label' => 'Simple Default',
            'title' => 'Simple Default Pagination',
            'blade_path' => 'resources/views/vendor/pagination/simple-default.blade.php',
            'summary' => 'Two-link simple paginator for previous/next navigation only.',
            'notes' => 'Simple paginator with only previous and next links.',
            'is_simple' => true,
        ],
        [
            'id' => 'simple-bootstrap-4',
            'label' => 'Simple Bootstrap 4',
            'title' => 'Simple Bootstrap 4 Pagination',
            'blade_path' => 'resources/views/vendor/pagination/simple-bootstrap-4.blade.php',
            'summary' => 'Simple paginator that uses Bootstrap list classes.',
            'notes' => 'Simple previous/next paginator with Bootstrap classes.',
            'is_simple' => true,
        ],
        [
            'id' => 'simple-tailwind',
            'label' => 'Simple Tailwind',
            'title' => 'Simple Tailwind Pagination',
            'blade_path' => 'resources/views/vendor/pagination/simple-tailwind.blade.php',
            'summary' => 'Simple Tailwind paginator with button-like previous/next links.',
            'notes' => 'Simple Tailwind-styled previous and next controls.',
            'is_simple' => true,
        ],
    ];

    return response()->json([
        'data' => $variants,
        'count' => count($variants),
    ]);
});

Route::get('/vendor/pagination/{id}', function ($id) {
    $variants = collect([
        [
            'id' => 'default',
            'label' => 'Default',
            'title' => 'Default Pagination',
            'blade_path' => 'resources/views/vendor/pagination/default.blade.php',
            'summary' => 'Basic pagination list with previous, next, and numbered links.',
            'notes' => 'Uses plain pagination classes and renders previous, number links, and next.',
            'is_simple' => false,
        ],
        [
            'id' => 'bootstrap-4',
            'label' => 'Bootstrap 4',
            'title' => 'Bootstrap 4 Pagination',
            'blade_path' => 'resources/views/vendor/pagination/bootstrap-4.blade.php',
            'summary' => 'Bootstrap pagination classes with active and disabled states.',
            'notes' => 'Uses Bootstrap page-item and page-link classes with active states.',
            'is_simple' => false,
        ],
        [
            'id' => 'semantic-ui',
            'label' => 'Semantic UI',
            'title' => 'Semantic UI Pagination',
            'blade_path' => 'resources/views/vendor/pagination/semantic-ui.blade.php',
            'summary' => 'Semantic UI menu-based pagination with chevron icons.',
            'notes' => 'Renders pagination inside a Semantic UI menu structure.',
            'is_simple' => false,
        ],
        [
            'id' => 'tailwind',
            'label' => 'Tailwind',
            'title' => 'Tailwind Pagination',
            'blade_path' => 'resources/views/vendor/pagination/tailwind.blade.php',
            'summary' => 'Responsive pagination with summary text and page links.',
            'notes' => 'Includes responsive compact mode and full mode with result summary.',
            'is_simple' => false,
        ],
        [
            'id' => 'simple-default',
            'label' => 'Simple Default',
            'title' => 'Simple Default Pagination',
            'blade_path' => 'resources/views/vendor/pagination/simple-default.blade.php',
            'summary' => 'Two-link simple paginator for previous/next navigation only.',
            'notes' => 'Simple paginator with only previous and next links.',
            'is_simple' => true,
        ],
        [
            'id' => 'simple-bootstrap-4',
            'label' => 'Simple Bootstrap 4',
            'title' => 'Simple Bootstrap 4 Pagination',
            'blade_path' => 'resources/views/vendor/pagination/simple-bootstrap-4.blade.php',
            'summary' => 'Simple paginator that uses Bootstrap list classes.',
            'notes' => 'Simple previous/next paginator with Bootstrap classes.',
            'is_simple' => true,
        ],
        [
            'id' => 'simple-tailwind',
            'label' => 'Simple Tailwind',
            'title' => 'Simple Tailwind Pagination',
            'blade_path' => 'resources/views/vendor/pagination/simple-tailwind.blade.php',
            'summary' => 'Simple Tailwind paginator with button-like previous/next links.',
            'notes' => 'Simple Tailwind-styled previous and next controls.',
            'is_simple' => true,
        ],
    ])->firstWhere('id', strtolower((string) $id));

    if (! $variants) {
        return response()->json(['message' => 'Record not found'], 404);
    }

    return response()->json($variants);
});

// Generic API bridge for converted React pages.
// Keeps list/show pages functional even when dedicated API controllers are absent.
$resourceModelMap = [
    'allowance-types' => AllowanceType::class,
    'announcements' => Announcement::class,
    'applicant-interviews' => ApplicantInterview::class,
    'applicants' => Applicant::class,
    'assets' => Asset::class,
    'asset-categories' => AssetCategory::class,
    'attendance' => Attendance::class,
    'chart-of-accounts' => ChartOfAccount::class,
    'deduction-types' => DeductionType::class,
    'departments' => Department::class,
    'employee-documents' => EmployeeDocument::class,
    'employee-leaves' => EmployeeLeave::class,
    'employees' => Employee::class,
    'holidays' => Holiday::class,
    'job-postings' => JobPosting::class,
    'journal-entries' => JournalEntry::class,
    'leave-balances' => LeaveBalance::class,
    'leave-types' => LeaveType::class,
    'offer-letters' => OfferLetter::class,
    'pagibig-ranges' => PagibigContributionRange::class,
    'payroll' => Payroll::class,
    'payroll-periods' => PayrollPeriod::class,
    'performance-goals' => PerformanceGoal::class,
    'performance-reviews' => PerformanceReview::class,
    'philhealth-ranges' => PhilhealthContributionRange::class,
    'positions' => Position::class,
    'shifts' => Shift::class,
    'sss-ranges' => SssContributionRange::class,
    'trainings' => Training::class,
    'users' => User::class,
];

$virtualResources = [
    'auth',
    'compliance',
    'dtr',
    'ess',
    'layouts',
    'partials',
    'permissions',
    'profile',
    'reports',
    'roles',
    'time-clock',
    'vendor',
];

$allowedResources = implode('|', array_merge(array_keys($resourceModelMap), $virtualResources));

Route::get('/{resource}', function ($resource) use ($resourceModelMap, $virtualResources) {
    if (isset($resourceModelMap[$resource])) {
        $model = $resourceModelMap[$resource];
        $rows = $model::query()
            ->orderBy('id', 'desc')
            ->limit((int) request('limit', 100))
            ->get();

        return response()->json([
            'data' => $rows,
            'count' => $model::count(),
        ]);
    }

    if (in_array($resource, $virtualResources, true)) {
        return response()->json([
            'data' => [],
            'count' => 0,
        ]);
    }

    return response()->json(['message' => 'Resource not found'], 404);
})->where('resource', $allowedResources);

Route::get('/{resource}/{id}', function ($resource, $id) use ($resourceModelMap, $virtualResources) {
    if (isset($resourceModelMap[$resource])) {
        $model = $resourceModelMap[$resource];
        $row = $model::find($id);

        if (!$row) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        return response()->json($row);
    }

    if (in_array($resource, $virtualResources, true)) {
        return response()->json([
            'id' => (int) $id,
            'name' => ucwords(str_replace('-', ' ', $resource)) . ' #' . $id,
        ]);
    }

    return response()->json(['message' => 'Resource not found'], 404);
})->where('resource', $allowedResources)->whereNumber('id');

