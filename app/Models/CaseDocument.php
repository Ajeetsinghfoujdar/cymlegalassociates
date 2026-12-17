<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseDocument extends Model
{
    protected $fillable = [
        'case_id', 'uploaded_by', 'title', 'document_category',
        'original_name', 'file_path', 'mime_type', 'file_size',
        'is_client_visible', 'is_client_requested', 'extracted_text', 'ai_summary',
    ];

    protected $casts = [
        'is_client_visible' => 'boolean',
        'is_client_requested' => 'boolean',
    ];

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
