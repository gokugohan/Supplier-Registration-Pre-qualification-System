<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id', 'tender_id', 'application_number', 'status',
        'submitted_at', 'legal_compliance_passed', 'total_score',
        'final_decision', 'decision_notes', 'decided_at', 'decided_by',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'decided_at' => 'datetime',
        'legal_compliance_passed' => 'boolean',
        'total_score' => 'decimal:2',
    ];

    public static function generateNumber(): string
    {
        $year = now()->year;
        $count = static::whereYear('created_at', $year)->count() + 1;
        return sprintf('APP-%d-%04d', $year, $count);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }

    public function sections()
    {
        return $this->hasMany(ApplicationSection::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function decider()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function getSectionProgress(): array
    {
        $sections = ['applicant_info', 'legal_docs', 'financial_capacity',
                     'technical_capacity', 'past_experience', 'key_personnel', 'declarations'];
        $completed = $this->sections()->where('is_complete', true)->pluck('section_type')->toArray();
        $progress = [];
        foreach ($sections as $section) {
            $progress[$section] = in_array($section, $completed);
        }
        return $progress;
    }

    public function isFullyComplete(): bool
    {
        return $this->sections()->where('is_complete', true)->count() === 7;
    }
}
