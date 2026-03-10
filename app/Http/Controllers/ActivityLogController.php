<?php

namespace App\Http\Controllers;

use App\Helpers\ListParams;
use App\Repositories\ActivityLogRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for activity log (audit trail). Admin only.
 */
class ActivityLogController extends Controller
{
    /** @var ActivityLogRepository */
    protected $repository;

    public function __construct(ActivityLogRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Display the activity log.
     */
    public function index(Request $request): View
    {
        $logs = $this->repository->paginate(
            ListParams::perPage($request),
            $request->get('model_type'),
            $request->get('user_id') ? (int) $request->get('user_id') : null,
            $request->get('action'),
            $request->get('search'),
            ListParams::sortBy($request),
            ListParams::sortOrder($request)
        );

        return view('reports.activity-log', compact('logs'));
    }
}
