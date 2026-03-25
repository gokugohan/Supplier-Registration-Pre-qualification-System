<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Supplier;
use App\Models\Tender;
use App\Services\EvaluationService;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function __construct(private EvaluationService $service) {}

    public function tenderSummary(Tender $tender)
    {
        abort_unless(auth()->user()->canManageTenders(), 403);
        $tender->load(['applications.supplier', 'applications.evaluations', 'evaluationCriteria', 'creator']);

        $applicationResults = [];
        foreach ($tender->applications as $app) {
            $result = $this->service->calculateFinalScore($app);
            $applicationResults[$app->id] = $result;
        }

        return view('reports.tender-summary', compact('tender', 'applicationResults'));
    }

    public function exportPdf(Tender $tender)
    {
        abort_unless(auth()->user()->canManageTenders(), 403);
        $tender->load(['applications.supplier', 'applications.evaluations', 'evaluationCriteria', 'creator']);

        $applicationResults = [];
        foreach ($tender->applications as $app) {
            $applicationResults[$app->id] = $this->service->calculateFinalScore($app);
        }

        $pdf = Pdf::loadView('reports.pdf.tender-summary', compact('tender', 'applicationResults'))
            ->setPaper('a4', 'landscape');

        $filename = "CNA-PreQual-Report-{$tender->reference_number}-" . now()->format('Ymd') . '.pdf';

        AuditLog::record('report.exported', $tender, [], ['format' => 'pdf', 'tender' => $tender->reference_number]);

        return $pdf->download($filename);
    }

    public function supplierHistory(Supplier $supplier)
    {
        abort_unless(auth()->user()->canManageTenders(), 403);
        $supplier->load(['applications.tender', 'applications.evaluations']);

        return view('reports.supplier-history', compact('supplier'));
    }

    public function auditLog()
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $logs = AuditLog::with('user')->latest()->paginate(50);
        return view('reports.audit-log', compact('logs'));
    }
}
