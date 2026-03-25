<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationCriteria extends Model
{
    protected $table = 'evaluation_criteria';

    protected $fillable = [
        'tender_id', 'name', 'description', 'criteria_type',
        'max_score', 'min_pass_score', 'is_mandatory', 'sort_order',
    ];

    protected $casts = [
        'max_score' => 'decimal:2',
        'min_pass_score' => 'decimal:2',
        'is_mandatory' => 'boolean',
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }

    public function isPassFail(): bool
    {
        return $this->criteria_type === 'pass_fail';
    }
}
