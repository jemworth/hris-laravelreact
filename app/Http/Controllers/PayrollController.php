<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\PayrollPeriod;
use App\Services\PayrollService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller for Payroll resource.
 */
class PayrollController extends Controller
{
    /** @var PayrollService */
    protected $payrollService;

    public function __construct(PayrollService $payrollService)
    {
        $this->payrollService = $payrollService;
    }

    /**
     * Display payroll list for a payroll period.
     */
    public function index(PayrollPeriod $payroll_period): View
    {
        $payrolls = $this->payrollService->getByPeriod($payroll_period);

        return view('payroll.index', [
            'payrollPeriod' => $payroll_period,
            'payrolls' => $payrolls,
        ]);
    }

    /**
     * Display payslip for a specific payroll.
     */
    public function show(PayrollPeriod $payroll_period, Payroll $payroll): View
    {
        $payroll->load(['employee', 'payrollPeriod', 'items']);

        return view('payroll.show', [
            'payrollPeriod' => $payroll_period,
            'payroll' => $payroll,
        ]);
    }

    /**
     * Generate payslip PDF (BMIS format).
     */
    public function viewPdf(PayrollPeriod $payroll_period, Payroll $payroll)
    {
        $payroll->load(['employee.department', 'employee.position', 'items']);
        $logoPath = public_path('images/logo.png');
        $logoBase64 = (file_exists($logoPath)) ? base64_encode(file_get_contents($logoPath)) : null;

        $pdf = app('dompdf.wrapper')->loadView('payroll.pdf', [
            'payroll' => $payroll,
            'payrollPeriod' => $payroll->payrollPeriod,
            'logoBase64' => $logoBase64,
        ]);
        $pdf->setPaper('a5', 'landscape');
        return $pdf->stream('payslip_' . $payroll->id . '.pdf', ['Attachment' => false]);
    }

    /**
     * Generate payroll for a period.
     */
    public function generate(PayrollPeriod $payroll_period): RedirectResponse
    {
        $created = $this->payrollService->generate($payroll_period);

        return redirect()
            ->route('payroll.index', $payroll_period)
            ->with('success', "Payroll generated. {$created} employee(s) added.");
    }
}
