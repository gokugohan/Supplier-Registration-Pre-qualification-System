<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Supplier;
use App\Models\Tender;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->isSupplier()) {
            return $this->supplierDashboard($user);
        } elseif ($user->isEvaluator()) {
            return $this->evaluatorDashboard($user);
        } else {
            return $this->officerDashboard($user);
        }
    }

    private function supplierDashboard($user)
    {
        $supplier = $user->supplier;
        $applications = $supplier
            ? Application::where('supplier_id', $supplier->id)
                ->with(['tender', 'documents'])
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $openTenders = Tender::where('status', 'published')
            ->where('prequalification_deadline', '>', now())
            ->orderBy('prequalification_deadline')
            ->take(5)
            ->get();

        return view('dashboard.supplier', compact('user', 'supplier', 'applications', 'openTenders'));
    }

    private function evaluatorDashboard($user)
    {
        $pendingEvaluations = Application::whereHas('tender', fn($q) => $q->where('status', 'published'))
            ->where('status', 'under_review')
            ->whereDoesntHave('evaluations', fn($q) => $q->where('evaluator_id', $user->id)->where('status', 'submitted'))
            ->with('supplier', 'tender')
            ->latest()
            ->take(10)
            ->get();

        $submittedEvaluations = Application::whereHas('evaluations', fn($q) =>
            $q->where('evaluator_id', $user->id)->where('status', 'submitted')
        )->count();

        return view('dashboard.evaluator', compact('user', 'pendingEvaluations', 'submittedEvaluations'));
    }

    private function officerDashboard($user)
    {
        $stats = [
            'total_tenders'         => Tender::count(),
            'published_tenders'     => Tender::where('status', 'published')->count(),
            'total_applications'    => Application::count(),
            'pending_review'        => Application::where('status', 'submitted')->count(),
            'under_review'          => Application::where('status', 'under_review')->count(),
            'total_suppliers'       => Supplier::count(),
            'active_suppliers'      => Supplier::where('status', 'active')->count(),
        ];

        $recentApplications = Application::with(['supplier', 'tender'])
            ->whereIn('status', ['submitted', 'under_review'])
            ->latest('submitted_at')
            ->take(10)
            ->get();

        $recentTenders = Tender::with('creator')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.officer', compact('user', 'stats', 'recentApplications', 'recentTenders'));
    }
}
