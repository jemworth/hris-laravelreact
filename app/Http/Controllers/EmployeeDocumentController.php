<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeDocumentRequest;
use App\Http\Requests\UpdateEmployeeDocumentRequest;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Services\EmployeeDocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller for EmployeeDocument resource (nested under employees).
 */
class EmployeeDocumentController extends Controller
{
    /** @var EmployeeDocumentService */
    protected $documentService;

    public function __construct(EmployeeDocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

    /**
     * Display documents for an employee.
     */
    public function index(Employee $employee): View
    {
        $documents = $this->documentService->getByEmployee($employee->id);

        return view('employee-documents.index', [
            'employee' => $employee,
            'documents' => $documents,
            'documentService' => $this->documentService,
        ]);
    }

    /**
     * Show the form for creating a document.
     */
    public function create(Employee $employee): View
    {
        return view('employee-documents.create', compact('employee'));
    }

    /**
     * Store a newly created document.
     */
    public function store(StoreEmployeeDocumentRequest $request, Employee $employee): RedirectResponse
    {
        $this->documentService->create($employee->id, $request->validated(), $request->file('file'));

        return redirect()
            ->route('employees.documents.index', $employee)
            ->with('success', 'Document uploaded successfully.');
    }

    /**
     * Show the form for editing a document.
     */
    public function edit(Employee $employee, EmployeeDocument $document): View
    {
        if ($document->employee_id !== $employee->id) {
            abort(404);
        }

        return view('employee-documents.edit', compact('employee', 'document'));
    }

    /**
     * Update the specified document.
     */
    public function update(UpdateEmployeeDocumentRequest $request, Employee $employee, EmployeeDocument $document): RedirectResponse
    {
        if ($document->employee_id !== $employee->id) {
            abort(404);
        }

        $this->documentService->update($document, $request->validated(), $request->file('file'));

        return redirect()
            ->route('employees.documents.index', $employee)
            ->with('success', 'Document updated successfully.');
    }

    /**
     * Remove the specified document.
     */
    public function destroy(Employee $employee, EmployeeDocument $document): RedirectResponse
    {
        if ($document->employee_id !== $employee->id) {
            abort(404);
        }

        $this->documentService->delete($document);

        return redirect()
            ->route('employees.documents.index', $employee)
            ->with('success', 'Document deleted successfully.');
    }

    /**
     * Download the document file.
     */
    public function download(Employee $employee, EmployeeDocument $document): StreamedResponse
    {
        if ($document->employee_id !== $employee->id) {
            abort(404);
        }

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->name . '.' . pathinfo($document->file_path, PATHINFO_EXTENSION)
        );
    }
}
