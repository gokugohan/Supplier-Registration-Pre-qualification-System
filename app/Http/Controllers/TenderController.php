<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\EvaluationCriteria;
use App\Models\Tender;
use App\Http\Requests\TenderRequest;
use Illuminate\Http\Request;

class TenderController extends Controller
{
    public function index()
    {
        $tenders = Tender::with('creator')
            ->where('status', 'published')
            ->where('prequalification_deadline', '>', now())
            ->orderBy('prequalification_deadline')
            ->paginate(12);

        return view('tenders.index', compact('tenders'));
    }

    public function adminIndex()
    {
        $tenders = Tender::with(['creator', 'applications'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('tenders.admin-index', compact('tenders'));
    }

    public function create()
    {
        return view('tenders.create');
    }

    public function store(TenderRequest $request)
    {
        $tender = Tender::create([
            ...$request->validated(),
            'reference_number'  => Tender::generateReferenceNumber($request->category),
            'created_by'        => auth()->id(),
            'status'            => 'draft',
        ]);

        // Create default CNA evaluation criteria
        $this->createDefaultCriteria($tender);

        AuditLog::record('tender.created', $tender, [], ['title' => $tender->title]);

        return redirect()->route('tenders.show', $tender)
            ->with('success', "Tender {$tender->reference_number} created successfully.");
    }

    public function show(Tender $tender)
    {
        $tender->load(['creator', 'evaluationCriteria', 'applications.supplier']);
        $userApplication = null;

        if (auth()->check() && auth()->user()->isSupplier()) {
            $supplier = auth()->user()->supplier;
            if ($supplier) {
                $userApplication = $tender->applications()->where('supplier_id', $supplier->id)->first();
            }
        }

        return view('tenders.show', compact('tender', 'userApplication'));
    }

    public function edit(Tender $tender)
    {
        abort_unless(in_array($tender->status, ['draft']), 403, 'Only draft tenders can be edited.');
        return view('tenders.edit', compact('tender'));
    }

    public function update(TenderRequest $request, Tender $tender)
    {
        abort_unless($tender->status === 'draft', 403, 'Only draft tenders can be edited.');
        $old = $tender->only(['title', 'status', 'prequalification_deadline']);
        $tender->update($request->validated());
        AuditLog::record('tender.updated', $tender, $old, $request->validated());

        return redirect()->route('tenders.show', $tender)->with('success', 'Tender updated.');
    }

    public function publish(Tender $tender)
    {
        abort_unless($tender->status === 'draft', 403, 'Only draft tenders can be published.');
        $tender->update(['status' => 'published', 'published_at' => now()]);
        AuditLog::record('tender.published', $tender, ['status' => 'draft'], ['status' => 'published']);

        return back()->with('success', "Tender {$tender->reference_number} is now published.");
    }

    public function close(Tender $tender)
    {
        abort_unless($tender->status === 'published', 403);
        $tender->update(['status' => 'closed']);
        AuditLog::record('tender.closed', $tender, ['status' => 'published'], ['status' => 'closed']);

        return back()->with('success', 'Tender closed for new applications.');
    }

    public function destroy(Tender $tender)
    {
        abort_unless($tender->status === 'draft', 403, 'Only draft tenders can be deleted.');
        AuditLog::record('tender.deleted', $tender, $tender->toArray(), []);
        $tender->delete();

        return redirect()->route('tenders.admin')->with('success', 'Tender deleted.');
    }

    private function createDefaultCriteria(Tender $tender): void
    {
        $criteria = [
            ['name' => 'Legal Compliance', 'criteria_type' => 'pass_fail', 'max_score' => null, 'min_pass_score' => null, 'is_mandatory' => true, 'sort_order' => 1, 'description' => 'Valid SORCA registration, NIF, tax clearance, and declarations.'],
            ['name' => 'Financial Capacity', 'criteria_type' => 'scored', 'max_score' => 30, 'min_pass_score' => 18, 'is_mandatory' => true, 'sort_order' => 2, 'description' => 'Financial strength based on audited accounts and bank references.'],
            ['name' => 'Technical Capacity', 'criteria_type' => 'scored', 'max_score' => 30, 'min_pass_score' => 18, 'is_mandatory' => true, 'sort_order' => 3, 'description' => 'Equipment, facilities, and quality systems.'],
            ['name' => 'Past Experience', 'criteria_type' => 'scored', 'max_score' => 25, 'min_pass_score' => 15, 'is_mandatory' => true, 'sort_order' => 4, 'description' => 'Relevant contracts in past 5 years.'],
            ['name' => 'Key Personnel', 'criteria_type' => 'scored', 'max_score' => 15, 'min_pass_score' => 9, 'is_mandatory' => true, 'sort_order' => 5, 'description' => 'Qualifications of key staff.'],
        ];

        foreach ($criteria as $c) {
            $tender->evaluationCriteria()->create($c);
        }
    }
}
