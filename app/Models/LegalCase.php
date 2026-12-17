<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegalCase extends Model
{
    protected $table = 'cases';

    protected $fillable = [
        'case_id', 'client_id', 'enquiry_id', 'assigned_advocate_id',
        'case_number', 'title', 'case_category', 'court_authority',
        'state', 'city', 'case_registration_date', 'current_status',
        'next_hearing_date', 'important_deadlines', 'internal_notes', 'case_summary',
    ];

    protected $casts = [
        'case_registration_date' => 'date',
        'next_hearing_date' => 'date',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function enquiry(): BelongsTo
    {
        return $this->belongsTo(Enquiry::class);
    }

    public function assignedAdvocate(): BelongsTo
    {
        return $this->belongsTo(Advocate::class, 'assigned_advocate_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(CaseAssignment::class, 'case_id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(CaseUpdate::class, 'case_id')
            ->orderBy('update_datetime')
            ->orderBy('id');
    }

    public function clientVisibleUpdates(): HasMany
    {
        return $this->hasMany(CaseUpdate::class, 'case_id')
            ->where('is_client_visible', true)
            ->orderBy('update_datetime')
            ->orderBy('id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CaseDocument::class, 'case_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'case_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'case_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'case_id');
    }
}
