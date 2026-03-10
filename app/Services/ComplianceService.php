<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Service for compliance and expiry alerts.
 */
class ComplianceService
{
    /**
     * Get documents expiring within given days (30, 60, 90).
     *
     * @return array{days_30: Collection, days_60: Collection, days_90: Collection, total: int}
     */
    public function getExpiringDocuments(?int $days30 = 30, ?int $days60 = 60, ?int $days90 = 90): array
    {
        $today = Carbon::today();
        $end30 = $today->copy()->addDays($days30);
        $end60 = $today->copy()->addDays($days60);
        $end90 = $today->copy()->addDays($days90);

        $documents = EmployeeDocument::with('employee')
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '>', $today)
            ->where('expiry_date', '<=', $end90)
            ->orderBy('expiry_date')
            ->get();

        $days30List = $documents->filter(fn ($d) => $d->expiry_date->lte($end30));
        $days60List = $documents->filter(fn ($d) => $d->expiry_date->gt($end30) && $d->expiry_date->lte($end60));
        $days90List = $documents->filter(fn ($d) => $d->expiry_date->gt($end60) && $d->expiry_date->lte($end90));

        return [
            'days_30' => $days30List,
            'days_60' => $days60List,
            'days_90' => $days90List,
            'all' => $documents,
            'total' => $documents->count(),
        ];
    }

    /**
     * Get total count of expiring documents (within 90 days).
     */
    public function getExpiringCount(): int
    {
        $today = Carbon::today();
        $end90 = $today->copy()->addDays(90);

        return EmployeeDocument::whereNotNull('expiry_date')
            ->where('expiry_date', '>', $today)
            ->where('expiry_date', '<=', $end90)
            ->count();
    }
}
