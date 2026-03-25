<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tender extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number', 'title', 'description', 'category', 'procuring_entity',
        'budget_estimate', 'prequalification_deadline', 'tender_deadline',
        'status', 'created_by', 'published_at', 'evaluation_notes',
    ];

    protected $casts = [
        'prequalification_deadline' => 'datetime',
        'tender_deadline' => 'datetime',
        'published_at' => 'datetime',
        'budget_estimate' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function evaluationCriteria()
    {
        return $this->hasMany(EvaluationCriteria::class)->orderBy('sort_order');
    }

    public function isOpen(): bool
    {
        return $this->status === 'published' && $this->prequalification_deadline->isFuture();
    }

    public static function generateReferenceNumber(string $category): string
    {
        $year = now()->year;
        $categoryCode = strtoupper(substr($category, 0, 3));
        $count = static::whereYear('created_at', $year)->count() + 1;
        return sprintf('CNA/%d/%s/%03d', $year, $categoryCode, $count);
    }
}
