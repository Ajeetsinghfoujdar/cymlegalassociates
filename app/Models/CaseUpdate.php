<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class CaseUpdate extends Model
{
    protected $fillable = [
        'case_id', 'updated_by', 'update_datetime', 'previous_status',
        'new_status', 'work_completed', 'next_action', 'next_hearing_date',
        'supporting_documents', 'is_client_visible', 'internal_notes',
        'email_delivery_status', 'whatsapp_delivery_status',
    ];

    protected $casts = [
        'update_datetime' => 'datetime',
        'next_hearing_date' => 'date',
        'supporting_documents' => 'array',
        'is_client_visible' => 'boolean',
    ];

    protected static function booted(): void
    {
        // Section 8: No previous update should be silently overwritten or deleted.
        static::deleting(function () {
            throw new LogicException('Case updates are immutable chronological records and cannot be deleted.');
        });
    }

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
