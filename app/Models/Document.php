<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'application_id', 'section_type', 'document_type', 'document_label',
        'file_name', 'file_path', 'file_size', 'mime_type', 'is_required',
        'verification_status', 'verified_by', 'verified_at', 'rejection_reason', 'uploaded_at',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'verified_at' => 'datetime',
        'uploaded_at' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getFileSizeFormattedAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 1) . ' MB';
    }
}
