<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Service for accounting and journal entries.
 */
class AccountingService
{
    /**
     * Create a payroll journal entry (Salaries Expense DR, Cash CR).
     */
    public function createPayrollJournalEntry(float $totalNet, string $reference, Carbon $date): ?JournalEntry
    {
        $salariesExpense = ChartOfAccount::where('code', '5100')->first();
        $cash = ChartOfAccount::where('code', '1100')->first();

        if (!$salariesExpense || !$cash) {
            return null;
        }

        return DB::transaction(function () use ($totalNet, $reference, $date, $salariesExpense, $cash) {
            $je = JournalEntry::create([
                'date' => $date,
                'reference' => $reference,
                'description' => "Payroll - {$reference}",
                'status' => 'posted',
            ]);

            JournalEntryLine::create([
                'journal_entry_id' => $je->id,
                'account_id' => $salariesExpense->id,
                'debit' => $totalNet,
                'credit' => 0,
                'memo' => 'Salaries expense',
            ]);

            JournalEntryLine::create([
                'journal_entry_id' => $je->id,
                'account_id' => $cash->id,
                'debit' => 0,
                'credit' => $totalNet,
                'memo' => 'Cash payment',
            ]);

            return $je;
        });
    }

    /**
     * Get journal entries paginated.
     */
    public function getJournalEntries(int $perPage = 10, ?string $search = null, ?string $sortBy = null, ?string $sortOrder = null)
    {
        $sortable = ['date', 'reference', 'description', 'status', 'created_at'];
        $query = JournalEntry::with('lines.account');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        \App\Helpers\SortHelper::applySort($query, $sortBy, $sortOrder, $sortable, 'date', 'desc');
        return $query->paginate($perPage);
    }
}
