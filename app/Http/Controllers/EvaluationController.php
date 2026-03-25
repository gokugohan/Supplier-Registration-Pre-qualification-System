<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Evaluation;
use App\Services\EvaluationService;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function __construct(private EvaluationService $service) {}

    public function index(Application $application)
    {
        $user = auth()->user();
        abort_unless($user->isEvaluator() || $user->isAdmin(), 403);
        abort_unless($application->status === 'under_review', 403, 'Application is not under evaluation.');

        $application->load(['supplier', 'tender.evaluationCriteria', 'sections', 'documents']);
        $myEvaluation = Evaluation::where('application_id', $application->id)
            ->where('evaluator_id', $user->id)
            ->first();

        return view('evaluations.score', compact('application', 'myEvaluation', 'user'));
    }

    public function store(Request $request, Application $application)
    {
        $user = auth()->user();
        abort_unless($user->isEvaluator() || $user->isAdmin(), 403);

        $criteria = $application->tender->evaluationCriteria()->where('criteria_type', 'scored')->get();

        $rules = [
            'legal_compliance'  => 'required|boolean',
            'overall_notes'     => 'nullable|string|max:2000',
        ];

        foreach ($criteria as $c) {
            $rules["scores.{$c->id}"] = "required|numeric|min:0|max:{$c->max_score}";
            $rules["notes.{$c->id}"] = "nullable|string|max:500";
        }

        $validated = $request->validate($rules);

        $criteriaScores = [];
        foreach ($criteria as $c) {
            $criteriaScores[$c->id] = [
                'score' => $validated['scores'][$c->id],
                'notes' => $validated['notes'][$c->id] ?? null,
            ];
        }

        $totalScore = array_sum(array_column($criteriaScores, 'score'));

        Evaluation::updateOrCreate(
            ['application_id' => $application->id, 'evaluator_id' => $user->id],
            [
                'criteria_scores'   => $criteriaScores,
                'legal_compliance'  => $validated['legal_compliance'],
                'total_score'       => $totalScore,
                'overall_notes'     => $validated['overall_notes'] ?? null,
                'status'            => 'draft',
            ]
        );

        return back()->with('success', 'Evaluation saved as draft.');
    }

    public function submit(Request $request, Application $application)
    {
        $user = auth()->user();
        abort_unless($user->isEvaluator() || $user->isAdmin(), 403);

        $evaluation = Evaluation::where('application_id', $application->id)
            ->where('evaluator_id', $user->id)
            ->firstOrFail();

        abort_unless($evaluation->status === 'draft', 403, 'Evaluation already submitted.');

        $passFail = $evaluation->legal_compliance && $evaluation->total_score >= 60 ? 'pass' : 'fail';

        $evaluation->update([
            'status'        => 'submitted',
            'pass_fail'     => $passFail,
            'submitted_at'  => now(),
        ]);

        AuditLog::record('evaluation.submitted', $application, [], [
            'evaluator_id' => $user->id,
            'total_score' => $evaluation->total_score,
        ]);

        return redirect()->route('applications.show', $application)
            ->with('success', 'Evaluation submitted successfully.');
    }

    public function summary(Application $application)
    {
        $user = auth()->user();
        abort_unless($user->canManageTenders() || $user->isAdmin(), 403);

        $application->load(['tender.evaluationCriteria', 'evaluations.evaluator', 'supplier']);
        $result = $this->service->calculateFinalScore($application);

        return view('evaluations.summary', compact('application', 'result'));
    }
}
