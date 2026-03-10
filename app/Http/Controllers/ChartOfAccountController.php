<?php

namespace App\Http\Controllers;

use App\Helpers\ListParams;
use App\Repositories\ChartOfAccountRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Chart of Accounts.
 */
class ChartOfAccountController extends Controller
{
    /** @var ChartOfAccountRepository */
    protected $repository;

    public function __construct(ChartOfAccountRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Display chart of accounts.
     */
    public function index(Request $request): View
    {
        $accounts = $this->repository->paginate(
            ListParams::perPage($request),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('chart-of-accounts.index', compact('accounts'));
    }
}
