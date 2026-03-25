<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationSection extends Model
{
    protected $fillable = [
        'application_id', 'section_type', 'data', 'is_complete', 'completed_at',
    ];

    protected $casts = [
        'data' => 'array',
        'is_complete' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
