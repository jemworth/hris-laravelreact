<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Employee;
use App\Services\AssetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for Asset resource.
 */
class AssetController extends Controller
{
    /** @var AssetService */
    protected $assetService;

    public function __construct(AssetService $assetService)
    {
        $this->assetService = $assetService;
    }

    public function index(Request $request): View
    {
        $assets = $this->assetService->paginate(
            \App\Helpers\ListParams::perPage($request),
            $request->get('search'),
            \App\Helpers\ListParams::sortBy($request),
            \App\Helpers\ListParams::sortOrder($request)
        );

        return view('assets.index', compact('assets'));
    }

    public function create(): View
    {
        $categories = AssetCategory::orderBy('name')->get();
        $employees = Employee::where('employment_status', 'Active')->orderBy('first_name')->get();

        return view('assets.create', compact('categories', 'employees'));
    }

    public function store(StoreAssetRequest $request): RedirectResponse
    {
        $this->assetService->create($request->validated());

        return redirect()->route('assets.index')->with('success', 'Asset created successfully.');
    }

    public function show(Asset $asset): View
    {
        $asset->load(['category', 'assignedEmployee']);

        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset): View
    {
        $categories = AssetCategory::orderBy('name')->get();
        $employees = Employee::where('employment_status', 'Active')->orderBy('first_name')->get();

        return view('assets.edit', compact('asset', 'categories', 'employees'));
    }

    public function update(UpdateAssetRequest $request, Asset $asset): RedirectResponse
    {
        $this->assetService->update($asset, $request->validated());

        return redirect()->route('assets.index')->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        $this->assetService->delete($asset);

        return redirect()->route('assets.index')->with('success', 'Asset deleted successfully.');
    }
}
