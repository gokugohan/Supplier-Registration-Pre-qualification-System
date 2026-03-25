<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'application_id', 'evaluator_id', 'criteria_scores', 'legal_compliance',
        'total_score', 'pass_fail', 'overall_notes', 'status', 'submitted_at',
    ];

    protected $casts = [
        'criteria_scores' => 'array',
        'legal_compliance' => 'boolean',
        'total_score' => 'decimal:2',
        'submitted_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    public function isSubmitted(): bool
    {
        return $this->status === 'submitted';
    }
}
