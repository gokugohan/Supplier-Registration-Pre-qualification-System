<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Supplier;
use App\Models\Tender;
use App\Services\EvaluationService;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function __construct(private EvaluationService $evaluationService) {}

    public function index()
    {
        $user = auth()->user();

        if ($user->isSupplier()) {
            $supplier = $user->supplier;
            abort_unless($supplier, 403, 'Please complete your supplier profile first.');
            $applications = Application::where('supplier_id', $supplier->id)
                ->with(['tender'])
                ->latest()
                ->paginate(15);
        } else {
            $applications = Application::with(['supplier', 'tender'])
                ->latest()
                ->paginate(20);
        }

        return view('applications.index', compact('applications'));
    }

    public function create(Tender $tender)
    {
        abort_unless($tender->isOpen(), 403, 'This tender is not open for applications.');
        $supplier = auth()->user()->supplier;
        abort_unless($supplier, 302, route('supplier.profile'));

        // Check if already applied
        $existing = Application::where('supplier_id', $supplier->id)
            ->where('tender_id', $tender->id)
            ->first();

        if ($existing) {
            return redirect()->route('applications.show', $existing)
                ->with('info', 'You have already applied to this tender.');
        }

        return view('applications.create', compact('tender', 'supplier'));
    }

    public function store(Tender $tender)
    {
        abort_unless($tender->isOpen(), 403, 'This tender is not open for applications.');
        $supplier = auth()->user()->supplier;
        abort_unless($supplier, 403);

        $application = Application::create([
            'supplier_id'           => $supplier->id,
            'tender_id'             => $tender->id,
            'application_number'    => Application::generateNumber(),
            'status'                => 'draft',
        ]);

        AuditLog::record('application.created', $application, [], [
            'tender_id' => $tender->id,
            'supplier_id' => $supplier->id,
        ]);

        return redirect()->route('applications.sections.show', [$application, 'applicant_info'])
            ->with('success', "Application {$application->application_number} created. Please complete all sections.");
    }

    public function show(Application $application)
    {
        $this->authorizeView($application);
        $application->load(['supplier', 'tender.evaluationCriteria', 'sections', 'documents', 'evaluations.evaluator']);

        $progress = $application->getSectionProgress();
        $documentStatus = [];

        $sectionTypes = ['legal_docs', 'financial_capacity', 'technical_capacity', 'past_experience', 'key_personnel', 'declarations'];
        foreach ($sectionTypes as $section) {
            $service = new \App\Services\DocumentService();
            $documentStatus[$section] = $service->getDocumentStatus($application, $section);
        }

        return view('applications.show', compact('application', 'progress', 'documentStatus'));
    }

    public function submit(Application $application)
    {
        $this->authorizeSupplier($application);
        abort_unless($application->status === 'draft', 403, 'Application cannot be submitted in its current state.');
        abort_unless($application->isFullyComplete(), 422, 'All sections must be completed before submitting.');

        $application->update([
            'status'        => 'submitted',
            'submitted_at'  => now(),
        ]);

        AuditLog::record('application.submitted', $application, ['status' => 'draft'], ['status' => 'submitted']);

        return redirect()->route('applications.show', $application)
            ->with('success', "Application {$application->application_number} submitted successfully.");
    }

    public function updateStatus(Request $request, Application $application)
    {
        abort_unless(auth()->user()->canManageTenders(), 403);
        $request->validate([
            'status' => 'required|in:under_review,compliant,non_compliant',
        ]);

        $old = $application->status;
        $application->update(['status' => $request->status]);
        AuditLog::record('application.status_changed', $application, ['status' => $old], ['status' => $request->status]);

        return back()->with('success', 'Application status updated.');
    }

    public function approve(Application $application, Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $result = $this->evaluationService->calculateFinalScore($application);

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        $this->evaluationService->applyFinalDecision($application, $result);

        return back()->with('success', 'Final decision applied: ' . ucfirst($application->fresh()->final_decision));
    }

    private function authorizeView(Application $application): void
    {
        $user = auth()->user();
        if ($user->isSupplier()) {
            abort_unless($user->supplier && $user->supplier->id === $application->supplier_id, 403);
        }
    }

    private function authorizeSupplier(Application $application): void
    {
        $user = auth()->user();
        abort_unless($user->isSupplier() && $user->supplier && $user->supplier->id === $application->supplier_id, 403);
    }
}
