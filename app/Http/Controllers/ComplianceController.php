<?php

namespace App\Http\Controllers;

use App\Services\ComplianceService;
use Illuminate\View\View;

/**
 * Controller for compliance and expiry alerts.
 */
class ComplianceController extends Controller
{
    /** @var ComplianceService */
    protected $complianceService;

    public function __construct(ComplianceService $complianceService)
    {
        $this->complianceService = $complianceService;
    }

    /**
     * Display expiring documents (30/60/90 days).
     */
    public function expiringDocuments(): View
    {
        $data = $this->complianceService->getExpiringDocuments();

        return view('compliance.expiring-documents', $data);
    }
}
