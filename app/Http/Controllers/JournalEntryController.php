<?php

namespace App\Http\Controllers;

use App\Helpers\ListParams;
use App\Models\JournalEntry;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Journal Entries.
 */
class JournalEntryController extends Controller
{
    /** @var AccountingService */
    protected $accountingService;

    public function __construct(AccountingService $accountingService)
    {
        $this->accountingService = $accountingService;
    }

    /**
     * Display journal entries.
     */
    public function index(Request $request): View
    {
        $journalEntries = $this->accountingService->getJournalEntries(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('journal-entries.index', compact('journalEntries'));
    }

    /**
     * Show a journal entry.
     */
    public function show(JournalEntry $journal_entry): View
    {
        $journal_entry->load('lines.account');

        return view('journal-entries.show', ['journalEntry' => $journal_entry]);
    }
}
