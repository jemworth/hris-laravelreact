<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use App\Services\DepartmentService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller for reports.
 */
class ReportController extends Controller
{
    /** @var ReportService */
    protected $reportService;

    /** @var DepartmentService */
    protected $departmentService;

    public function __construct(ReportService $reportService, DepartmentService $departmentService)
    {
        $this->reportService = $reportService;
        $this->departmentService = $departmentService;
    }

    /**
     * Display reports menu.
     */
    public function index(): View
    {
        return view('reports.index');
    }

    /**
     * Employee demographics report.
     */
    public function employeeDemographics(Request $request): View
    {
        $departments = $this->departmentService->all();
        $data = $this->reportService->employeeDemographics(
            $request->get('start_date'),
            $request->get('end_date'),
            $request->get('department_id') ?: null
        );

        return view('reports.employee-demographics', compact('data', 'departments'));
    }

    /**
     * Attendance summary report.
     */
    public function attendanceSummary(Request $request): View
    {
        $departments = $this->departmentService->all();
        $data = $this->reportService->attendanceSummary(
            $request->get('start_date'),
            $request->get('end_date'),
            $request->get('department_id') ?: null
        );

        return view('reports.attendance-summary', compact('data', 'departments'));
    }

    /**
     * Leave utilization report.
     */
    public function leaveUtilization(Request $request): View
    {
        $departments = $this->departmentService->all();
        $data = $this->reportService->leaveUtilization(
            $request->get('start_date'),
            $request->get('end_date'),
            $request->get('department_id') ?: null
        );

        return view('reports.leave-utilization', compact('data', 'departments'));
    }

    /**
     * Payroll register report.
     */
    public function payrollRegister(Request $request): View
    {
        $departments = $this->departmentService->all();
        $data = $this->reportService->payrollRegister(
            $request->get('start_date'),
            $request->get('end_date'),
            $request->get('department_id') ?: null
        );

        return view('reports.payroll-register', compact('data', 'departments'));
    }

    /**
     * Tax contributions report.
     */
    public function taxContributions(Request $request): View
    {
        $departments = $this->departmentService->all();
        $data = $this->reportService->taxContributions(
            $request->get('start_date'),
            $request->get('end_date'),
            $request->get('department_id') ?: null
        );

        return view('reports.tax-contributions', compact('data', 'departments'));
    }

    /**
     * Performance trends report.
     */
    public function performanceTrends(Request $request): View
    {
        $departments = $this->departmentService->all();
        $data = $this->reportService->performanceTrends(
            $request->get('start_date'),
            $request->get('end_date'),
            $request->get('department_id') ?: null
        );

        return view('reports.performance-trends', compact('data', 'departments'));
    }

    /**
     * Export report as CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $report = $request->get('report');
        $params = [
            $request->get('start_date'),
            $request->get('end_date'),
            $request->get('department_id') ?: null,
        ];
        switch ($report) {
            case 'employee-demographics':
                $data = $this->reportService->employeeDemographics(...$params);
                break;
            case 'attendance-summary':
                $data = $this->reportService->attendanceSummary(...$params);
                break;
            case 'leave-utilization':
                $data = $this->reportService->leaveUtilization(...$params);
                break;
            case 'payroll-register':
                $data = $this->reportService->payrollRegister(...$params);
                break;
            case 'tax-contributions':
                $data = $this->reportService->taxContributions(...$params);
                break;
            case 'performance-trends':
                $data = $this->reportService->performanceTrends(...$params);
                break;
            default:
                abort(404);
        }

        $filename = $report . '-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($report, $data) {
            $handle = fopen('php://output', 'w');
            $this->writeCsvRows($handle, $report, $data);
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Write CSV rows based on report type.
     */
    protected function writeCsvRows($handle, string $report, array $data): void
    {
        switch ($report) {
            case 'employee-demographics':
                fputcsv($handle, ['Employee ID', 'Name', 'Department', 'Position', 'Gender']);
                foreach ($data['employees'] ?? [] as $e) {
                    fputcsv($handle, [$e->employee_id, $e->full_name, optional($e->department)->name, optional($e->position)->name, $e->gender ?? '']);
                }
                break;
            case 'attendance-summary':
                fputcsv($handle, ['Date', 'Employee', 'Department', 'Time In', 'Time Out']);
                foreach ($data['records'] ?? [] as $r) {
                    fputcsv($handle, [optional($r->date)->format('Y-m-d'), optional($r->employee)->full_name, optional(optional($r->employee)->department)->name, $r->time_in ?? '', $r->time_out ?? '']);
                }
                break;
            case 'leave-utilization':
                fputcsv($handle, ['Employee', 'Leave Type', 'Start', 'End', 'Days', 'Status']);
                foreach ($data['leaves'] ?? [] as $l) {
                    fputcsv($handle, [optional($l->employee)->full_name, optional($l->leaveType)->name, optional($l->start_date)->format('Y-m-d'), optional($l->end_date)->format('Y-m-d'), $l->days, $l->status]);
                }
                break;
            case 'payroll-register':
                fputcsv($handle, ['Employee', 'Department', 'Gross', 'Deductions', 'Net']);
                foreach ($data['payrolls'] ?? [] as $p) {
                    fputcsv($handle, [optional($p->employee)->full_name, optional(optional($p->employee)->department)->name, $p->gross_salary, $p->total_deductions, $p->net_salary]);
                }
                break;
            case 'tax-contributions':
                fputcsv($handle, ['Employee', 'SSS', 'PhilHealth', 'Pag-IBIG', 'Tax']);
                foreach ($data['payrolls'] ?? [] as $p) {
                    fputcsv($handle, [optional($p->employee)->full_name, $p->sss, $p->philhealth, $p->pagibig, $p->tax]);
                }
                break;
            case 'performance-trends':
                fputcsv($handle, ['Employee', 'Review Date', 'Rating', 'Department']);
                foreach ($data['reviews'] ?? [] as $r) {
                    fputcsv($handle, [optional($r->employee)->full_name, optional($r->review_date)->format('Y-m-d'), $r->overall_rating, optional(optional($r->employee)->department)->name]);
                }
                break;
        }
    }
}
