<?php

namespace App\Services;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Evaluation;

class EvaluationService
{
    /**
     * CNA Scoring Framework:
     * - Legal Compliance: Pass/Fail (mandatory)
     * - Financial Capacity: 30 pts (min 18)
     * - Technical Capacity: 30 pts (min 18)
     * - Past Experience:   25 pts (min 15)
     * - Key Personnel:     15 pts (min 9)
     * Total: 100 pts, min 60 to qualify
     */
    public function calculateFinalScore(Application $application): array
    {
        $evaluations = Evaluation::where('application_id', $application->id)
            ->where('status', 'submitted')
            ->with('evaluator')
            ->get();

        if ($evaluations->isEmpty()) {
            return ['error' => 'No submitted evaluations found.'];
        }

        // Average criteria scores across all evaluators
        $criteriaAverages = [];
        $legalVotes = [];

        foreach ($evaluations as $eval) {
            $legalVotes[] = $eval->legal_compliance;
            $scores = $eval->criteria_scores ?? [];
            foreach ($scores as $criteriaId => $data) {
                if (!isset($criteriaAverages[$criteriaId])) {
                    $criteriaAverages[$criteriaId] = [];
                }
                $criteriaAverages[$criteriaId][] = $data['score'] ?? 0;
            }
        }

        // Average each criteria
        $averagedScores = [];
        foreach ($criteriaAverages as $criteriaId => $scores) {
            $averagedScores[$criteriaId] = round(array_sum($scores) / count($scores), 2);
        }

        $totalScore = array_sum($averagedScores);
        $legalPassed = !in_array(false, $legalVotes, true) && !in_array(null, $legalVotes, true);

        // Check minimums against evaluation criteria
        $criteria = $application->tender->evaluationCriteria()->where('criteria_type', 'scored')->get();
        $failedCriteria = [];
        foreach ($criteria as $c) {
            $score = $averagedScores[$c->id] ?? 0;
            if ($c->min_pass_score && $score < $c->min_pass_score) {
                $failedCriteria[] = "{$c->name} (scored {$score}/{$c->max_score}, minimum {$c->min_pass_score})";
            }
        }

        $passedMinimums = empty($failedCriteria);
        $isQualified = $legalPassed && $passedMinimums && $totalScore >= 60;

        return [
            'total_score'       => round($totalScore, 2),
            'criteria_scores'   => $averagedScores,
            'legal_passed'      => $legalPassed,
            'passed_minimums'   => $passedMinimums,
            'failed_criteria'   => $failedCriteria,
            'is_qualified'      => $isQualified,
            'evaluator_count'   => $evaluations->count(),
        ];
    }

    public function applyFinalDecision(Application $application, array $result): void
    {
        $oldStatus = $application->status;

        $application->update([
            'total_score'           => $result['total_score'],
            'legal_compliance_passed' => $result['legal_passed'],
            'final_decision'        => $result['is_qualified'] ? 'qualified' : 'not_qualified',
            'status'                => $result['is_qualified'] ? 'approved' : 'rejected',
            'decided_at'            => now(),
            'decided_by'            => auth()->id(),
            'decision_notes'        => $result['is_qualified']
                ? "Qualified with score {$result['total_score']}/100."
                : "Not qualified. Reasons: " . implode('; ', array_filter([
                    !$result['legal_passed'] ? 'Failed legal compliance' : '',
                    !$result['passed_minimums'] ? implode(', ', $result['failed_criteria']) : '',
                    $result['total_score'] < 60 ? "Total score {$result['total_score']} below minimum 60" : '',
                ])),
        ]);

        AuditLog::record('application.decided', $application, ['status' => $oldStatus], [
            'status' => $application->status,
            'final_decision' => $application->final_decision,
            'total_score' => $application->total_score,
        ]);
    }
}
