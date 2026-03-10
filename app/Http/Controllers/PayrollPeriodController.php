<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePayrollPeriodRequest;
use App\Http\Requests\UpdatePayrollPeriodRequest;
use App\Models\PayrollPeriod;
use App\Helpers\ListParams;
use App\Services\PayrollPeriodService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for PayrollPeriod resource.
 */
class PayrollPeriodController extends Controller
{
    /** @var PayrollPeriodService */
    protected $payrollPeriodService;

    public function __construct(PayrollPeriodService $payrollPeriodService)
    {
        $this->payrollPeriodService = $payrollPeriodService;
    }

    /**
     * Display a listing of payroll periods.
     */
    public function index(Request $request): View
    {
        $payrollPeriods = $this->payrollPeriodService->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('payroll-periods.index', compact('payrollPeriods'));
    }

    /**
     * Show the form for creating a new payroll period.
     */
    public function create(): View
    {
        return view('payroll-periods.create');
    }

    /**
     * Store a newly created payroll period.
     */
    public function store(StorePayrollPeriodRequest $request): RedirectResponse
    {
        $this->payrollPeriodService->create($request->validated());

        return redirect()->route('payroll-periods.index')->with('success', 'Payroll period created successfully.');
    }

    /**
     * Display the specified payroll period.
     */
    public function show(PayrollPeriod $payroll_period): View
    {
        $payroll_period->load(['processedBy', 'payrolls.employee']);

        return view('payroll-periods.show', ['payrollPeriod' => $payroll_period]);
    }

    /**
     * Show the form for editing the specified payroll period.
     */
    public function edit(PayrollPeriod $payroll_period): View
    {
        return view('payroll-periods.edit', ['payrollPeriod' => $payroll_period]);
    }

    /**
     * Update the specified payroll period.
     */
    public function update(UpdatePayrollPeriodRequest $request, PayrollPeriod $payroll_period): RedirectResponse
    {
        $this->payrollPeriodService->update($payroll_period, $request->validated());

        return redirect()->route('payroll-periods.index')->with('success', 'Payroll period updated successfully.');
    }

    /**
     * Remove the specified payroll period.
     */
    public function destroy(PayrollPeriod $payroll_period): RedirectResponse
    {
        $this->payrollPeriodService->delete($payroll_period);

        return redirect()->route('payroll-periods.index')->with('success', 'Payroll period deleted successfully.');
    }
}
