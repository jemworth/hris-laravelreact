<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for dashboard.
 */
class DashboardController extends Controller
{
    /** @var DashboardService */
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Display the dashboard with metrics.
     */
    public function index(Request $request): View
    {
        $metrics = $this->dashboardService->getMetrics();

        $calYear = (int) ($request->get('year') ?? now()->year);
        $calMonth = (int) ($request->get('month') ?? now()->month);
        $calYear = max(2010, min(2040, $calYear));
        $calMonth = max(1, min(12, $calMonth));

        $calDate = \Carbon\Carbon::createFromDate($calYear, $calMonth, 1);
        $birthdaysThisMonth = $this->dashboardService->getBirthdaysForMonth($calYear, $calMonth, 10);
        $holidaysThisMonth = $this->dashboardService->getHolidaysForMonth($calYear, $calMonth);
        $leaveDaysThisMonth = $this->dashboardService->getAllLeaveDaysForMonth($calYear, $calMonth);

        $prevDate = $calDate->copy()->subMonth();
        $nextDate = $calDate->copy()->addMonth();
        $prevUrl = route('dashboard', ['year' => $prevDate->year, 'month' => $prevDate->month]);
        $nextUrl = route('dashboard', ['year' => $nextDate->year, 'month' => $nextDate->month]);
        $todayUrl = route('dashboard');
        $isViewingCurrentMonth = $calYear === (int) now()->year && $calMonth === (int) now()->month;

        return view('dashboard.index', compact(
            'metrics',
            'calDate', 'birthdaysThisMonth', 'holidaysThisMonth', 'leaveDaysThisMonth',
            'prevUrl', 'nextUrl', 'todayUrl', 'isViewingCurrentMonth'
        ));
    }
}
