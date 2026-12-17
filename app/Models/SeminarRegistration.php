<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeminarRegistration extends Model
{
    protected $fillable = [
        'registration_code', 'seminar_id', 'lead_id', 'full_name', 'email',
        'whatsapp_number', 'country', 'city', 'professional_category',
        'seminar_topic', 'attendance_type', 'questions_comments',
        'reminder_sent', 'feedback_sent', 'feedback_response', 'feedback_rating',
    ];

    protected $casts = [
        'reminder_sent' => 'boolean',
        'feedback_sent' => 'boolean',
    ];

    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
